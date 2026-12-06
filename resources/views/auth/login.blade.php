@extends('layouts.auth')
@section('title', 'Masuk | Singgah')
@section('page', 'login')
@section('quote', 'Selamat datang kembali. Liburanmu sudah menunggu.')
@section('content')
<form data-form="login" method="post" action="{{ route('login') }}" novalidate>
@csrf
<h1>Masuk</h1><p class="sub">Lanjutkan merencanakan liburan kamu.</p>
@if (session('status'))<p class="msg ok" role="status">{{ session('status') }}</p>@endif
<div class="fld{{ $errors->has('email') ? ' bad' : '' }}"><label for="email">Email</label><div class="inp"><input id="email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" value="{{ old('email', $emailCookie) }}"></div><p class="err">{{ $errors->first('email') }}</p></div>
<div class="fld{{ $errors->has('pw') ? ' bad' : '' }}"><label for="pw">Kata sandi</label><div class="inp"><input id="pw" name="pw" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password"><button type="button" class="eye" aria-label="Tampilkan kata sandi"><i data-lucide="eye"></i></button></div><p class="err">{{ $errors->first('pw') }}</p></div>
<div class="row"><label class="chk"><input type="checkbox" name="ingat" {{ old('ingat', $emailCookie) ? 'checked' : '' }}>Ingat saya</label><a href="#">Lupa kata sandi?</a></div>
<button class="btn p" type="submit"><span>Masuk</span><i data-lucide="arrow-right"></i></button>
<p class="alt">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</form>
@endsection