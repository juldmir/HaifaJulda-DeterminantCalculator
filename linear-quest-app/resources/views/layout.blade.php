<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Linear Quest — @yield('title')</title>
<link href="https://fonts.googleapis.com/css2?family=Chewy&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/quest.css') }}" rel="stylesheet">
</head><body>
<aside><div class="logo">Linear<br>Quest</div><div class="tag">Determinan • Adjoin • Invers • Latihan</div>
<a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"> Beranda</a>
<a href="{{ route('materi') }}" class="{{ request()->routeIs('materi') ? 'on' : '' }}"> Materi</a>
<a href="{{ route('det2') }}" class="{{ request()->routeIs('det2') ? 'on' : '' }}"> Kalkulator 2×2</a>
<a href="{{ route('det3') }}" class="{{ request()->routeIs('det3') ? 'on' : '' }}"> Kalkulator 3×3</a>
<a href="{{ route('inv') }}" class="{{ request()->routeIs('inv') ? 'on' : '' }}"> Adjoin &amp; Invers</a>
</aside>
<main>@yield('content')</main>
<script src="{{ asset('js/quest.js') }}"></script>
</body></html>