<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $uid = $request->user()->id;
        $hari = today()->toDateString();

        Pemesanan::selesaikanYangLewat();

        $aktifStatus = ['menunggu', 'dikonfirmasi'];
        $aktif = Pemesanan::terkait($uid)->whereIn('status', $aktifStatus)->count();
        $baru = Pemesanan::terkait($uid)->whereIn('status', $aktifStatus)->whereDate('created_at', $hari)->count();

        $properti = Properti::milik($uid);
        $jmlProperti = $properti->count();
        $jmlAktif = $properti->where('status', 'aktif')->count();

        // hunian: malam terisi 30 hari ke depan dibanding kapasitas properti aktif
        $akhir = today()->addDays(30)->toDateString();
        $terisi = (int) DB::scalar(
            "SELECT COALESCE(SUM(GREATEST(0, DATEDIFF(LEAST(b.check_out, CAST(? AS DATE)), GREATEST(b.check_in, CAST(? AS DATE))))), 0)
             FROM pemesanan b JOIN properti p ON p.id = b.properti_id
             WHERE p.owner_id = ? AND b.status IN ('menunggu','dikonfirmasi','selesai')",
            [$akhir, $hari, $uid]
        );
        $hunian = $jmlAktif > 0 ? min(100, (int) round($terisi / ($jmlAktif * 30) * 100)) : 0;

        // pendapatan bulan ini
        $bulanIni = Pemesanan::whereHas('properti', fn ($q) => $q->where('owner_id', $uid))
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->whereBetween('check_in', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);
        $pendapatan = (int) (clone $bulanIni)->sum('total');
        $jmlPendapatan = (clone $bulanIni)->count();
        if ($pendapatan >= 1000000) {
            $pv = (int) round($pendapatan / 1000000);
            $ps = ' jt';
        } else {
            $pv = (int) round($pendapatan / 1000);
            $ps = ' rb';
        }

        // grafik check-in minggu ini
        $sen = now()->startOfWeek(Carbon::MONDAY);
        $per = Pemesanan::terkait($uid)
            ->where('status', '!=', 'dibatalkan')
            ->whereBetween('check_in', [$sen->toDateString(), $sen->copy()->addDays(6)->toDateString()])
            ->selectRaw('check_in, COUNT(*) as c')
            ->groupBy('check_in')
            ->pluck('c', 'check_in');
        $hrs = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $jml = [];
        for ($i = 0; $i < 7; $i++) {
            $jml[] = (int) ($per[$sen->copy()->addDays($i)->toDateString()] ?? 0);
        }
        $maks = max(1, max($jml));

        $aktivitas = Pemesanan::terkait($uid)->with(['properti', 'pemesan'])->latest()->limit(5)->get();
        $baris = Pemesanan::terkait($uid)->with(['properti', 'pemesan'])->orderByDesc('check_in')->limit(50)->get();

        return view('dashboard', compact(
            'uid', 'aktif', 'baru', 'properti', 'jmlProperti', 'jmlAktif', 'hunian',
            'pv', 'ps', 'jmlPendapatan', 'hrs', 'jml', 'maks', 'aktivitas', 'baris'
        ));
    }
}