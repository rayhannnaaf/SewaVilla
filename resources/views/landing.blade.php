@extends('layouts.landing')
@section('title', 'Singgah | Sewa rumah dan villa')
@section('page', 'landing')
@section('content')
<main>
<section class="hero"><div class="wrap">
<div>
<span class="eyebrow rv"><i></i>Rumah dan villa di 40+ kota</span>
<h1 class="rv" style="--d:.08s">Menginap, <em>tapi terasa pulang.</em></h1>
<p class="lead rv" style="--d:.16s">Sewa rumah atau villa lengkap dengan dapur, halaman, dan suasana tenang. Pilih tanggal, bayar, lalu berangkat.</p>
<div class="cta rv" style="--d:.24s"><a class="btn p" href="#properti"><span>Cari properti</span><i data-lucide="arrow-right"></i></a><a class="btn" href="#mitra">Jadi mitra</a></div>
<div class="stats rv" style="--d:.32s"><div><b data-count="1200" data-suf="+">1.200+</b><span>properti</span></div><div><b>4,8</b><span>rating tamu</span></div></div>
</div>
<div class="mock rv" style="--d:.2s">
<div class="ph"><i data-lucide="mountain"></i></div>
<h3>Villa Kabut, Batu</h3><p>Rp 1.850.000 per malam</p>
<div class="chip c1"><i data-lucide="check-circle-2"></i>Tersedia 14 sampai 17 Okt</div>
<div class="chip c2"><i data-lucide="star"></i>4,9 dari 212 ulasan</div>
</div>
</div></section>

<section class="sec-s"><div class="wrap">
<form class="srch-f rv" novalidate>
<label>Lokasi<input name="lokasi" type="text" placeholder="Batu, Ubud, Yogyakarta"></label>
<label>Check-in<input type="date"></label>
<label>Check-out<input type="date"></label>
<label>Tamu<input type="number" min="1" value="2"></label>
<button class="btn p" type="submit"><i data-lucide="search"></i><span>Cari</span></button>
</form></div></section>

<section class="props" id="properti"><div class="wrap">
<div class="ph-head rv"><h2>Pilihan minggu ini</h2>
<div class="tabs"><button class="on" data-f="all">Semua</button><button data-f="villa">Villa</button><button data-f="rumah">Rumah</button></div></div>
<div class="pgrid">
@php $ikon = ['villa' => 'mountain', 'rumah' => 'home', 'kamar' => 'bed-double', 'apartemen' => 'building-2']; @endphp
@foreach ($properti as $p)
<article class="pc rv" style="--d:{{ number_format(($loop->index % 3) * 0.08, 2) }}s" data-type="{{ $p->tipe }}" data-loc="{{ \Illuminate\Support\Str::lower($p->nama . ' ' . $p->kota) }}">
<div class="ph"><i data-lucide="{{ $ikon[$p->tipe] ?? 'home' }}"></i><span class="tg">{{ ucfirst($p->tipe) }}</span></div>
<div class="pb">
<h3><a href="{{ route('pemesanan.create', $p) }}">{{ $p->nama }}</a></h3>
<p class="loc"><i data-lucide="map-pin"></i>{{ $p->kota }}</p>
<div class="meta"><span><i data-lucide="users"></i>{{ $p->kapasitas }} tamu</span></div>
<div class="pr"><b>{{ rupiah($p->harga_malam) }}</b> per malam</div>
</div>
</article>
@endforeach
</div>
@if ($properti->isEmpty())
<p class="empty" style="display:block">Belum ada properti yang tayang. Jadilah mitra pertama kami.</p>
@else
<p class="empty">Belum ada properti di lokasi itu. Coba kata kunci lain.</p>
@endif
</div></section>

<section class="feat" id="kenapa"><div class="wrap">
<h2 class="rv">Menginap tanpa kejutan yang tidak enak.</h2>
<div>
<div class="item rv"><div class="ic"><i data-lucide="home"></i></div><div><h3>Foto dan harga apa adanya</h3><p>Yang kamu lihat di halaman adalah yang kamu temui saat tiba.</p></div></div>
<div class="item rv"><div class="ic"><i data-lucide="calendar"></i></div><div><h3>Pembatalan fleksibel</h3><p>Rencana berubah? Batalkan gratis sampai tiga hari sebelum check-in.</p></div></div>
<div class="item rv"><div class="ic"><i data-lucide="shield-check"></i></div><div><h3>Pemilik terverifikasi</h3><p>Setiap properti kami kunjungi dulu sebelum tayang.</p></div></div>
<div class="item rv"><div class="ic"><i data-lucide="phone"></i></div><div><h3>Bantuan tiap hari</h3><p>Tim kami membalas dalam sepuluh menit, termasuk akhir pekan.</p></div></div>
</div></div></section>

<section class="band" id="mitra"><div class="wrap rv">
<div><h2>Punya rumah atau villa yang sering kosong?</h2><p>Pasang di Singgah. Kami urus pemesanan, kamu cukup menyambut tamunya.</p></div>
<a class="btn w" href="{{ route('register') }}"><span>Jadi mitra</span><i data-lucide="arrow-right"></i></a>
</div></section>
</main>

<footer class="ft"><div class="wrap">
<div class="ft-top">
<div class="ft-brand"><a href="{{ url('/') }}" class="logo"><b></b>Singgah</a>
<p>Rumah dan villa pilihan untuk liburan keluarga, kerja dari jauh, dan akhir pekan yang tidak direncanakan.</p>
<div class="nl"><input type="email" placeholder="Email untuk kabar promo" aria-label="Email untuk kabar promo"><button class="btn w" aria-label="Berlangganan"><i data-lucide="send"></i></button></div>
<p class="nl-msg" role="status" aria-live="polite"></p></div>
<div class="ft-col"><h4>Jelajahi</h4><a href="#properti">Villa</a><a href="#properti">Rumah</a><a href="#">Promo</a><a href="#">Panduan menginap</a></div>
<div class="ft-col"><h4>Perusahaan</h4><a href="#">Tentang kami</a><a href="#">Karier</a><a href="#mitra">Jadi mitra</a><a href="#">Pusat bantuan</a></div>
<div class="ft-col"><h4>Kontak</h4><a href="#">halo@singgah.id</a><a href="#">+62 812 0000 1234</a><span>Malang, Jawa Timur</span></div>
</div>
<div class="ft-word" aria-hidden="true">Singgah</div>
<div class="ft-bot"><span>© 2026 Singgah. Dibuat di Indonesia.</span>
<div class="soc"><a href="#" aria-label="Instagram"><i data-lucide="instagram"></i></a><a href="#" aria-label="Facebook"><i data-lucide="facebook"></i></a><a href="#" aria-label="Twitter"><i data-lucide="twitter"></i></a><a href="#" aria-label="YouTube"><i data-lucide="youtube"></i></a></div></div>
</div></footer>
@endsection