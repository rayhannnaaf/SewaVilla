<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PropertiController extends Controller
{
    public function index(Request $request)
    {
        $rows = Properti::milik($request->user()->id);

        return view('properti.index', compact('rows'));
    }

    public function create()
    {
        return view('properti.form', [
            'properti' => new Properti(['tipe' => 'villa', 'kapasitas' => 2, 'status' => 'aktif']),
        ]);
    }

    public function store(Request $request)
    {
        Properti::create($this->validasi($request) + ['owner_id' => $request->user()->id]);

        return redirect()->route('properti.index')->with('status', 'Properti ditambahkan.');
    }

    public function edit(Properti $properti)
    {
        Gate::authorize('update', $properti);

        return view('properti.form', compact('properti'));
    }

    public function update(Request $request, Properti $properti)
    {
        Gate::authorize('update', $properti);
        $properti->update($this->validasi($request));

        return redirect()->route('properti.index')->with('status', 'Properti diperbarui.');
    }

    public function destroy(Properti $properti)
    {
        Gate::authorize('delete', $properti);

        $adaPesanan = $properti->pemesanan()
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->where('check_out', '>=', today()->toDateString())
            ->exists();

        if ($adaPesanan) {
            return back()->with('status', 'Properti masih punya pemesanan aktif. Batalkan dulu, atau ubah statusnya menjadi nonaktif.');
        }

        $properti->delete();

        return redirect()->route('properti.index')->with('status', 'Properti dihapus.');
    }

    public function pdf(Request $request)
    {
        $status = in_array($request->query('status'), ['aktif', 'nonaktif'], true) ? $request->query('status') : '';
        $rows = Properti::milik($request->user()->id, $status);

        return Pdf::loadView('properti.pdf', [
            'rows' => $rows,
            'pemilik' => $request->user()->name,
            'status' => $status,
        ])->setPaper('a4', 'landscape')
          ->stream('laporan-properti-' . now()->format('Ymd') . '.pdf');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'kota' => ['required', 'string', 'max:80'],
            'tipe' => ['required', 'in:villa,rumah,kamar,apartemen'],
            'harga_malam' => ['required', 'integer', 'min:1', 'max:999999999'],
            'kapasitas' => ['required', 'integer', 'between:1,50'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}