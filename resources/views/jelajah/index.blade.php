@extends('layouts.app')
@section('title', 'Jelajah | Singgah')
@section('content')
<h1>Jelajah properti</h1>
<p class="sub">Pilih properti, lalu pesan untuk tanggal yang kamu mau.</p>
<div class="pn"><div class="tw"><table>
<thead><tr><th>Properti</th><th>Kota</th><th>Tipe</th><th>Harga / malam</th><th>Kapasitas</th><th>Pemilik</th><th></th></tr></thead><tbody>
@forelse ($rows as $r)
<tr>
<td>{{ $r->nama }}</td><td>{{ $r->kota }}</td><td>{{ ucfirst($r->tipe) }}</td>
<td>{{ rupiah($r->harga_malam) }}</td><td>{{ $r->kapasitas }} tamu</td><td>{{ $r->owner->name }}</td>
<td><a class="mini go" href="{{ route('pemesanan.create', $r) }}">Pesan</a></td>
</tr>
@empty
<tr><td colspan="7" style="text-align:center;color:#64748b">Belum ada properti dari pengguna lain.</td></tr>
@endforelse
</tbody></table></div><p class="empty">Tidak ada properti yang cocok dengan pencarian.</p></div>
@endsection