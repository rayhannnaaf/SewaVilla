@extends('layouts.app')
@section('title', 'Ubah pemesanan | Singgah')
@section('nosearch', '1')
@section('content')
<h1>Ubah pemesanan</h1>
<p class="sub">{{ $pemesanan->properti->nama }} · {{ rupiah($pemesanan->properti->harga_malam) }} per malam · maksimal {{ $pemesanan->properti->kapasitas }} tamu</p>
<div class="pn" style="max-width:560px;margin-top:1rem">
<form method="post" action="{{ route('pemesanan.update', $pemesanan) }}" novalidate>
@csrf @method('PUT')
<x-fld name="check_in" label="Check-in"><input id="check_in" name="check_in" type="date" min="{{ today()->toDateString() }}" value="{{ old('check_in', $pemesanan->check_in) }}"></x-fld>
<x-fld name="check_out" label="Check-out"><input id="check_out" name="check_out" type="date" min="{{ today()->toDateString() }}" value="{{ old('check_out', $pemesanan->check_out) }}"></x-fld>
<x-fld name="tamu" label="Jumlah tamu"><input id="tamu" name="tamu" type="number" min="1" max="{{ $pemesanan->properti->kapasitas }}" value="{{ old('tamu', $pemesanan->tamu) }}"></x-fld>
<p class="sub">Total dihitung ulang dengan harga per malam saat ini.</p>
<button class="mini go" type="submit">Simpan perubahan</button> <a class="mini" href="{{ route('pemesanan.index') }}">Batal</a>
</form></div>
@endsection