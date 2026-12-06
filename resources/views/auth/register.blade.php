@extends('layouts.auth')
@section('title', 'Daftar | Singgah')
@section('page', 'register')
@section('quote', 'Satu akun untuk semua tempat menginap.')
@section('content')
<form data-form="register" method="post" action="{{ route('register') }}" novalidate>
@csrf
<h1>Buat akun</h1><p class="sub">Gratis, tanpa biaya langganan.</p>
<div class="fld{{ $errors->has('nama') ? ' bad' : '' }}"><label for="nama">Nama lengkap</label><div class="inp"><input id="nama" name="nama" type="text" placeholder="Nama kamu" autocomplete="name" value="{{ old('nama') }}"></div><p class="err">{{ $errors->first('nama') }}</p></div>
<div class="fld{{ $errors->has('email') ? ' bad' : '' }}"><label for="email">Email</label><div class="inp"><input id="email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" value="{{ old('email') }}"></div><p class="err">{{ $errors->first('email') }}</p></div>
<div class="fld{{ $errors->has('pw') ? ' bad' : '' }}"><label for="pw">Kata sandi</label><div class="inp"><input id="pw" name="pw" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password"><button type="button" class="eye" aria-label="Tampilkan kata sandi"><i data-lucide="eye"></i></button></div><p class="err">{{ $errors->first('pw') }}</p></div>
<div class="fld{{ $errors->has('pw2') ? ' bad' : '' }}"><label for="pw2">Ulangi kata sandi</label><div class="inp"><input id="pw2" name="pw2" type="password" placeholder="Ketik ulang kata sandi" autocomplete="new-password"><button type="button" class="eye" aria-label="Tampilkan kata sandi"><i data-lucide="eye"></i></button></div><p class="err">{{ $errors->first('pw2') }}</p></div>
<div class="fld{{ $errors->has('setuju') ? ' bad' : '' }}"><label class="chk"><input type="checkbox" name="setuju" required {{ old('setuju') ? 'checked' : '' }}>Aku setuju dengan syarat penggunaan</label><p class="err">{{ $errors->first('setuju') }}</p></div>
<button class="btn p" type="submit"><span>Daftar</span><i data-lucide="arrow-right"></i></button>
<p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</form>
@endsection