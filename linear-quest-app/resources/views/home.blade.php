@extends('layout')
@section('title','Beranda')
@section('content')
<style>
  .levels.levels-stack {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 760px; 
  }
  .levels.levels-stack > br {
    display: none;
  }
  .levels.levels-stack .tile {
    width: 100%;
  }
</style>

<div class="hero">
  <div>
    <h1>Linear Quest</h1>
    <p class="sub" style="margin:0">Taklukkan determinan, adjoin, dan invers!.</p>
  </div>
</div><br>

<div class="levels levels-stack">
  <a class="tile" href="{{ route('materi') }}"><span class="ico"></span><h3>Materi</h3>Sarrus, minor, kofaktor, perluasan kofaktor, adjoin, dan invers. </a>
  <a class="tile" href="{{ route('det2') }}"><span class="ico"></span><h3>Kalkulator 2×2</h3>Determinan dengan rumus <code>ad − bc</code> atau ekspansi kofaktor.</a>
  <a class="tile" href="{{ route('det3') }}"><span class="ico"></span><h3>Kalkulator 3×3</h3>Determinan dengan metode Sarrus atau ekspansi kofaktor.</a>
  <a class="tile" href="{{ route('inv') }}"><span class="ico"></span><h3>Adjoin &amp; Invers</h3>Menghitung adjoin dan invers matriks 2×2 dan 3×3.</a>
</div>
@endsection