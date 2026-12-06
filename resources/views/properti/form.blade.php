@extends('layouts.app')
@section('title', ($properti->exists ? 'Ubah' : 'Tambah') . ' properti | Singgah')
@section('nosearch', '1')
@section('content')
<h1>{{ $properti->exists ? 'Ubah properti' : 'Tambah properti' }}</h1>
<div class="pn" style="max-width:560px;margin-top:1rem">
<form method="post" action="{{ $properti->exists ? route('properti.update', $properti) : route('properti.store') }}" novalidate>
@csrf
@if ($properti->exists) @method('PUT') @endif
<x-fld name="nama" label="Nama properti"><input id="nama" name="nama" type="text" value="{{ old('nama', $properti->nama) }}"></x-fld>
<x-fld name="kota" label="Kota"><input id="kota" name="kota" type="text" value="{{ old('kota', $properti->kota) }}"></x-fld>
<x-fld name="tipe" label="Tipe"><select id="tipe" name="tipe">@foreach (['villa', 'rumah', 'kamar', 'apartemen'] as $o)<option value="{{ $o }}" @selected(old('tipe', $properti->tipe) === $o)>{{ ucfirst($o) }}</option>@endforeach</select></x-fld>
<x-fld name="harga_malam" label="Harga per malam (Rp)"><input id="harga_malam" name="harga_malam" type="text" inputmode="numeric" placeholder="750000" value="{{ old('harga_malam', $properti->harga_malam) }}"></x-fld>
<x-fld name="kapasitas" label="Kapasitas tamu"><input id="kapasitas" name="kapasitas" type="number" min="1" max="50" value="{{ old('kapasitas', $properti->kapasitas) }}"></x-fld>
<x-fld name="status" label="Status"><select id="status" name="status">@foreach (['aktif', 'nonaktif'] as $o)<option value="{{ $o }}" @selected(old('status', $properti->status) === $o)>{{ ucfirst($o) }}</option>@endforeach</select></x-fld>
<x-fld name="deskripsi" label="Deskripsi"><textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $properti->deskripsi) }}</textarea></x-fld>
<button class="mini go" type="submit">Simpan</button> <a class="mini" href="{{ route('properti.index') }}">Batal</a>
</form></div>
@endsection