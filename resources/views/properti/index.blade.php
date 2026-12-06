@extends('layouts.app')
@section('title', 'Properti | Singgah')
@section('content')
<div class="hd"><h1>Properti saya</h1>
<span>
<form class="rowf" method="get" action="{{ route('properti.pdf') }}" target="_blank">
<select class="mini" name="status" aria-label="Filter status"><option value="">Semua</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
<button class="mini" type="submit">Cetak PDF</button>
</form>
<a class="mini go" href="{{ route('properti.create') }}">Tambah properti</a>
</span></div>
<div class="pn"><div class="tw"><table>
<thead><tr><th>Nama</th><th>Kota</th><th>Tipe</th><th>Harga / malam</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse ($rows as $r)
<tr>
<td>{{ $r->nama }}</td><td>{{ $r->kota }}</td><td>{{ ucfirst($r->tipe) }}</td>
<td>{{ rupiah($r->harga_malam) }}</td><td>{{ $r->kapasitas }} tamu</td>
<td><span @class(['tag', 'go' => $r->status === 'aktif'])>{{ ucfirst($r->status) }}</span></td>
<td>
<a class="mini" href="{{ route('properti.edit', $r) }}">Ubah</a>
<form class="rowf" method="post" action="{{ route('properti.destroy', $r) }}" onsubmit="return confirm('Hapus properti ini?')">@csrf @method('DELETE')<button class="mini" type="submit">Hapus</button></form>
</td>
</tr>
@empty
<tr><td colspan="7" style="text-align:center;color:#64748b">Belum ada properti. Klik "Tambah properti".</td></tr>
@endforelse
</tbody></table></div><p class="empty">Tidak ada properti yang cocok dengan pencarian.</p></div>
@endsection