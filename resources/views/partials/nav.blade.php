<div class="topbar"><div class="wrap">
    <span><i data-lucide="tag"></i>Diskon 15% untuk menginap 3 malam atau lebih</span>
    <span class="tb2"><i data-lucide="phone"></i>+62 812 0000 1234</span>
</div></div>

<header class="nav"><div class="wrap">
    <a href="{{ url('/') }}" class="logo"><b></b>Singgah</a>
    <button class="burger" aria-label="Buka menu" aria-expanded="false"><i data-lucide="menu"></i></button>
    <nav class="links">
        <a href="{{ url('/') }}#properti">Properti</a>
        <a href="{{ url('/') }}#kenapa">Keunggulan</a>
        <a href="{{ url('/') }}#mitra">Jadi mitra</a>

        @auth
            <a href="{{ route('dashboard') }}">Halo, {{ auth()->user()->nama }}</a>
            <form id="form-keluar" method="POST" action="{{ route('logout') }}" class="out-f">
                @csrf
                <button type="button" class="btn p" data-out>Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="btn p">Daftar gratis</a>
        @endauth
    </nav>
</div></header>