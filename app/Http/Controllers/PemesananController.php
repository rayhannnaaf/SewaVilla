<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;
        Pemesanan::selesaikanYangLewat();

        $peran = in_array($request->query('peran'), ['saya', 'masuk'], true) ? $request->query('peran') : '';
        $s = (string) $request->query('status');
        $status = isset(Pemesanan::STATUS[$s]) ? $s : '';

        $rows = Pemesanan::with(['properti', 'pemesan'])
            ->when($peran === 'saya', fn ($q) => $q->where('user_id', $uid))
            ->when($peran === 'masuk', fn ($q) => $q->whereHas('properti', fn ($p) => $p->where('owner_id', $uid)))
            ->when($peran === '', fn ($q) => $q->terkait($uid))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('check_in')
            ->limit(200)
            ->get();

        $pilih = Properti::where('status', 'aktif')
            ->where('owner_id', '!=', $uid)
            ->orderBy('nama')
            ->get(['id', 'nama', 'kota']);

        return view('pemesanan.index', compact('rows', 'pilih', 'peran', 'status'));
    }

    public function pilih(Request $request)
    {
        $request->validate(['id' => ['required', 'exists:properti,id']]);

        return redirect()->route('pemesanan.create', $request->input('id'));
    }

    public function create(Request $request, Properti $properti)
    {
        $this->bisaDipesan($request, $properti);

        return view('pemesanan.pesan', compact('properti'));
    }

    public function store(Request $request, Properti $properti)
    {
        $this->bisaDipesan($request, $properti);

        $data = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'tamu' => ['required', 'integer', 'between:1,' . $properti->kapasitas],
        ]);

        return DB::transaction(function () use ($request, $properti, $data) {
            // kunci baris properti supaya dua pesanan tidak bisa masuk di tanggal yang sama
            Properti::whereKey($properti->id)->lockForUpdate()->first();

            if ($this->bentrok($properti->id, $data['check_in'], $data['check_out'])) {
                return back()->withErrors(['check_in' => 'Tanggal itu sudah terisi. Pilih tanggal lain.'])->withInput();
            }

            Pemesanan::create([
                'properti_id' => $properti->id,
                'user_id' => $request->user()->id,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'tamu' => $data['tamu'],
                'total' => $this->malam($data['check_in'], $data['check_out']) * (int) $properti->harga_malam,
            ]);

            return redirect()->route('dashboard')->with('status', 'Pemesanan dibuat. Menunggu konfirmasi pemilik.');
        });
    }

    public function edit(Pemesanan $pemesanan)
    {
        Gate::authorize('update', $pemesanan);
        $pemesanan->load('properti');

        return view('pemesanan.edit', compact('pemesanan'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        Gate::authorize('update', $pemesanan);
        $properti = $pemesanan->properti;

        $data = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'tamu' => ['required', 'integer', 'between:1,' . $properti->kapasitas],
        ]);

        return DB::transaction(function () use ($pemesanan, $properti, $data) {
            Properti::whereKey($properti->id)->lockForUpdate()->first();
            $terkini = Pemesanan::whereKey($pemesanan->id)->lockForUpdate()->first();

            // bisa saja sudah dikonfirmasi atau dibatalkan pemilik saat form dibuka
            if ($terkini->status !== 'menunggu') {
                return redirect()->route('pemesanan.index')->with('status', 'Pemesanan sudah tidak bisa diubah.');
            }
            if ($this->bentrok($properti->id, $data['check_in'], $data['check_out'], $pemesanan->id)) {
                return back()->withErrors(['check_in' => 'Tanggal itu sudah terisi. Pilih tanggal lain.'])->withInput();
            }

            $terkini->update([
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'tamu' => $data['tamu'],
                'total' => $this->malam($data['check_in'], $data['check_out']) * (int) $properti->harga_malam,
            ]);

            return redirect()->route('pemesanan.index')->with('status', 'Pemesanan diperbarui.');
        });
    }

    public function destroy(Pemesanan $pemesanan)
    {
        Gate::authorize('delete', $pemesanan);
        $pemesanan->delete();

        return back()->with('status', 'Pemesanan dihapus.');
    }

    public function konfirmasi(Pemesanan $pemesanan)
    {
        Gate::authorize('konfirmasi', $pemesanan);
        $pemesanan->update(['status' => 'dikonfirmasi']);

        return back()->with('status', 'Pemesanan dikonfirmasi.');
    }

    public function batal(Pemesanan $pemesanan)
    {
        Gate::authorize('batal', $pemesanan);
        $pemesanan->update(['status' => 'dibatalkan']);

        return back()->with('status', 'Pemesanan dibatalkan.');
    }

    private function bisaDipesan(Request $request, Properti $properti): void
    {
        abort_unless(
            $properti->status === 'aktif' && (int) $properti->owner_id !== (int) $request->user()->id,
            404
        );
    }

    private function bentrok(int $propertiId, string $masuk, string $keluar, ?int $kecuali = null): bool
    {
        return Pemesanan::where('properti_id', $propertiId)
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->where('check_in', '<', $keluar)
            ->where('check_out', '>', $masuk)
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))
            ->exists();
    }

    private function malam(string $masuk, string $keluar): int
    {
        return (int) round(Carbon::parse($masuk)->diffInDays(Carbon::parse($keluar)));
    }
}