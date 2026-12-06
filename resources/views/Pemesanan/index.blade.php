@extends('layouts.app')
@section('title', 'Pemesanan | Singgah')
@section('content')
<div class="hd"><h1>Pemesanan</h1>
<form class="rowf" method="get" action="{{ route('pemesanan.pilih') }}">
<select class="mini" name="id" required aria-label="Pilih properti">
@if ($pilih->isEmpty())
<option value="">Belum ada properti dari pengguna lain</option>
@else
<option value="">Pilih properti</option>
@foreach ($pilih as $o)<option value="{{ $o->id }}">{{ $o->nama }} ({{ $o->kota }})</option>@endforeach
@endif
</select>
<button class="mini go" type="submit">Pesan baru</button>
</form></div>

<form method="get" action="{{ route('pemesanan.index') }}" style="display:flex;gap:.5rem;flex-wrap:wrap;margin:.75rem 0">
<select class="mini" name="peran" aria-label="Peran">
<option value="">Semua pemesanan</option>
<option value="saya" @selected($peran === 'saya')>Pesanan saya</option>
<option value="masuk" @selected($peran === 'masuk')>Masuk ke properti saya</option>
</select>
<select class="mini" name="status" aria-label="Status">
<option value="">Semua status</option>
@foreach (\App\Models\Pemesanan::STATUS as $k => $v)<option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>@endforeach
</select>
<button class="mini" type="submit">Terapkan</button>
</form>

<div class="pn"><div class="tw"><table>
<thead><tr><th>Properti</th><th>Pemesan</th><th>Check-in</th><th>Check-out</th><th>Malam</th><th>Tamu</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse ($rows as $r)
<tr>
<td>{{ $r->properti->nama }}</td>
<td>{{ $r->pemesan->name }}@if ((int) $r->user_id === (int) auth()->id()) (kamu)@endif</td>
<td>{{ $r->check_in_label }}</td><td>{{ $r->check_out_label }}</td>
<td>{{ $r->malam }}</td><td>{{ $r->tamu }}</td><td>{{ rupiah($r->total) }}</td>
<td><span @class(['tag', 'go' => $r->status === 'dikonfirmasi', 'no' => $r->status === 'dibatalkan'])>{{ \App\Models\Pemesanan::STATUS[$r->status] }}</span></td>
<td style="white-space:nowrap">@include('pemesanan._aksi', ['b' => $r])</td>
</tr>
@empty
<tr><td colspan="9" style="text-align:center;color:#64748b">Belum ada pemesanan yang cocok.</td></tr>
@endforelse
</tbody></table></div><p class="empty">Tidak ada pemesanan yang cocok dengan pencarian.</p></div>
@endsection