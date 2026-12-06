@extends('layouts.app')
@section('title', 'Dashboard | Singgah')
@section('page', 'dash')
@section('content')
<h1 class="rv">Selamat datang, <span data-user>{{ auth()->user()->name }}</span></h1>
<p class="sub rv" style="--d:.05s">Ringkasan pemesananmu dan pemesanan di properti milikmu.</p>

<div class="kpi">
<div class="k rv"><span>Pemesanan aktif</span><b data-count="{{ $aktif }}">{{ $aktif }}</b><em>{{ $baru }} baru hari ini</em></div>
<div class="k rv" style="--d:.07s"><span>Tingkat hunian</span><b data-count="{{ $hunian }}" data-suf="%">{{ $hunian }}%</b><em>30 hari ke depan</em></div>
<div class="k rv" style="--d:.14s"><span>Pendapatan bulan ini</span><b data-count="{{ $pv }}" data-pre="Rp " data-suf="{{ $ps }}">Rp {{ $pv }}{{ $ps }}</b><em>{{ $jmlPendapatan }} pemesanan</em></div>
<div class="k rv" style="--d:.21s"><span>Properti terdaftar</span><b data-count="{{ $jmlProperti }}">{{ $jmlProperti }}</b><em>{{ $jmlAktif }} aktif</em></div>
</div>

<div class="grid2">
<div class="pn rv"><h3>Check-in minggu ini</h3>
<div class="bars">@foreach ($jml as $c)<i style="--h:{{ max(4, (int) round($c / $maks * 100)) }}%" title="{{ $c }} check-in"></i>@endforeach</div>
<div class="days">@foreach ($hrs as $h)<span>{{ $h }}</span>@endforeach</div></div>
<div class="pn rv" style="--d:.1s"><h3>Aktivitas terbaru</h3><ul class="act">
@forelse ($aktivitas as $r)
@php
  $siapa = (int) $r->user_id === (int) $uid ? 'Kamu' : $r->pemesan->name;
  $teks = $r->status === 'dibatalkan'
      ? 'Pesanan ' . $r->properti->nama . ' oleh ' . $siapa . ' dibatalkan'
      : $siapa . ' memesan ' . $r->properti->nama . ', ' . $r->malam . ' malam';
@endphp
<li>{{ $teks }}<time>{{ $r->created_at->diffForHumans() }}</time></li>
@empty
<li>Belum ada aktivitas.<time></time></li>
@endforelse
</ul></div>
</div>

<div class="pn rv" id="properti">
<div class="hd"><h3>Properti saya</h3>
<span><a class="mini" href="{{ route('properti.index') }}">Kelola</a> <a class="mini go" href="{{ route('properti.pdf') }}" target="_blank" rel="noopener">Cetak PDF</a></span></div>
<div class="tw"><table><thead><tr><th>Properti</th><th>Kota</th><th>Harga / malam</th><th>Status</th><th>Pesanan</th><th>Pendapatan</th></tr></thead><tbody>
@forelse ($properti->take(5) as $p)
<tr><td>{{ $p->nama }}</td><td>{{ $p->kota }}</td><td>{{ rupiah($p->harga_malam) }}</td>
<td><span @class(['tag', 'go' => $p->status === 'aktif'])>{{ ucfirst($p->status) }}</span></td>
<td>{{ (int) $p->jml_pesanan }}</td><td>{{ rupiah($p->pendapatan) }}</td></tr>
@empty
<tr><td colspan="6" style="text-align:center;color:#64748b">Belum ada properti. Tambahkan lewat menu Properti.</td></tr>
@endforelse
</tbody></table></div>
@if ($properti->count() > 5)<p class="sub" style="margin-top:.75rem">Menampilkan 5 dari {{ $properti->count() }} properti. <a href="{{ route('properti.index') }}">Lihat semua</a></p>@endif
</div>

<div class="pn rv" id="pemesanan"><h3>Daftar pemesanan</h3>
<div class="tw"><table><thead><tr><th>Tamu</th><th>Properti</th><th>Check-in</th><th>Malam</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse ($baris as $r)
<tr>
<td>{{ $r->pemesan->name }}@if ((int) $r->user_id === (int) $uid) (kamu)@endif</td>
<td>{{ $r->properti->nama }}</td>
<td>{{ $r->check_in_label }}</td>
<td>{{ $r->malam }}</td>
<td><span @class(['tag', 'go' => $r->status === 'dikonfirmasi', 'no' => $r->status === 'dibatalkan'])>{{ \App\Models\Pemesanan::STATUS[$r->status] }}</span></td>
<td style="white-space:nowrap">@include('pemesanan._aksi', ['b' => $r])</td>
</tr>
@empty
<tr><td colspan="6" style="text-align:center;color:#64748b">Belum ada pemesanan. Coba pesan lewat menu Jelajah.</td></tr>
@endforelse
</tbody></table></div>
<p class="empty">Tidak ada pemesanan yang cocok dengan pencarian.</p></div>
@endsection