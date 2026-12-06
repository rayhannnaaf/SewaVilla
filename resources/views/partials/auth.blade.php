@include('partials.head')
<div class="auth">
<aside class="side"><a href="{{ url('/') }}" class="logo"><b></b>Singgah</a><q>@yield('quote')</q><small>© 2026 Singgah</small><span class="ring a"></span><span class="ring b"></span></aside>
<div class="formbox">
@yield('content')
</div></div>
@include('partials.scripts')