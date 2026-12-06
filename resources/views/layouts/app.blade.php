@include('partials.head')
<div class="app">
<aside class="sb">
<a href="{{ route('dashboard') }}" class="logo"><b></b>Singgah</a>
<a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])><i data-lucide="layout-dashboard"></i>Ringkasan</a>
<a href="{{ route('properti.index') }}" @class(['on' => request()->routeIs('properti.*')])><i data-lucide="home"></i>Properti</a>
<a href="{{ route('jelajah') }}" @class(['on' => request()->routeIs('jelajah', 'pemesanan.create', 'pemesanan.pilih')])><i data-lucide="compass"></i>Jelajah</a>
<a href="{{ route('pemesanan.index') }}" @class(['on' => request()->routeIs('pemesanan.index', 'pemesanan.edit')])><i data-lucide="list-checks"></i>Pemesanan</a>
<a href="#"><i data-lucide="calendar"></i>Kalender</a>
<a href="#"><i data-lucide="star"></i>Ulasan</a>
<a href="#"><i data-lucide="settings"></i>Pengaturan</a>
<a href="#" class="out" data-out><i data-lucide="log-out"></i>Keluar</a>
</aside>
<div class="main">
<header class="top">
<button class="menu" aria-label="Buka menu" aria-expanded="false"><i data-lucide="menu"></i></button>
<div class="srch" @hasSection('nosearch') hidden @endif><i data-lucide="search"></i><input id="q" type="search" placeholder="Cari tamu atau properti" aria-label="Cari"></div>
<div class="me"><span data-user>{{ auth()->user()->name }}</span><div class="av" data-ini>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div></div>
</header>
<div class="pg">
@if (session('status'))<p class="msg ok" role="status">{{ session('status') }}</p>@endif
@yield('content')
</div></div></div>
<div class="scrim"></div>
<form id="form-keluar" method="post" action="{{ route('logout') }}" hidden>@csrf</form>
@include('partials.scripts')