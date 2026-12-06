@extends('layouts.app')
@section('title', 'Pesan ' . $properti->nama . ' | Singgah')
@section('nosearch', '1')
@section('content')
<h1>Pesan {{ $properti->nama }}</h1>
<p class="sub">{{ $properti->kota }} · {{ rupiah($properti->harga_malam) }} per malam · maksimal {{ $properti->kapasitas }} tamu</p>
<div class="pn" style="max-width:560px;margin-top:1rem">
<form method="post" action="{{ route('pemesanan.store', $properti) }}" novalidate>
@csrf
<x-fld name="check_in" label="Check-in"><input id="check_in" name="check_in" type="date" min="{{ today()->toDateString() }}" value="{{ old('check_in') }}"></x-fld>
<x-fld name="check_out" label="Check-out"><input id="check_out" name="check_out" type="date" min="{{ today()->toDateString() }}" value="{{ old('check_out') }}"></x-fld>
<x-fld name="tamu" label="Jumlah tamu"><input id="tamu" name="tamu" type="number" min="1" max="{{ $properti->kapasitas }}" value="{{ old('tamu', 1) }}"></x-fld>
<p class="sub">Total dihitung otomatis dari jumlah malam saat pesanan disimpan.</p>
<button class="mini go" type="submit">Pesan sekarang</button> <a class="mini" href="{{ route('jelajah') }}">Batal</a>
</form></div>
@endsection