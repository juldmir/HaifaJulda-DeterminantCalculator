@extends('layout')
@section('title','Materi')
@php
use App\Services\LinearAlgebra as LA;
$ex = [[2, 1, 3], [0, -1, 4], [1, 2, 5]];
$sarrus = LA::sarrus($ex)['steps'];
$kof = LA::expansion($ex, 'baris', 0)['steps'];
$ex2 = [[4, 7], [2, 6]];
$inv2 = LA::adjInverse($ex2)['steps'];
@endphp
@section('content')
<h1>Materi</h1><p class="sub">Pilih Materi yang ingin Liquires pelajari!</p>
<div class="chips" id="tabs">
<button data-tab="sarrus" class="on">Sarrus</button><button data-tab="minor">Minor</button><button data-tab="kofaktor">Kofaktor</button><button data-tab="perluasan">Perluasan Kofaktor</button><button data-tab="adjoin">Adjoin</button><button data-tab="invers">Invers</button></div>
<div class="card pane on" data-pane="sarrus">
<h3>Aturan Sarrus (khusus 3×3)</h3>
Cara cepat menghitung determinan matriks 3×3: salin dua kolom pertama ke sebelah kanan, jumlahkan hasil kali tiga diagonal ↘, lalu kurangi dengan jumlah hasil kali tiga diagonal ↙.
<div class="formula">det(A) = (aei + bfg + cdh) − (ceg + afh + bdi)</div>
<div class="note">⚠️ Sarrus <b>hanya</b> berlaku untuk 3×3. Untuk ukuran 4×4 ke atas gunakan kofaktor.</div>
<b>Contoh:</b> A = [2 1 3; 0 −1 4; 1 2 5]
<div style="margin-top:12px">@include('partials.steps', ['steps' => $sarrus])</div>
<a class="btn" href="{{ route('det3') }}">Coba di Kalkulator 3×3 </a></div>

<div class="card pane" data-pane="minor">
<h3>Minor</h3>
Minor <b>Mᵢⱼ</b> adalah determinan matriks yang tersisa setelah <b>baris ke-i dan kolom ke-j dicoret</b>. Klik elemen mana saja di matriks bawah untuk melihat minornya.
<div class="explorer two" style="margin-top:14px" data-explorer>
<div><div class="mx"><div class="lb">Klik sebuah elemen</div><table id="exm"></table></div></div>
<div id="exout" class="note" style="margin:0"></div></div>
<div class="formula">Mᵢⱼ = det( A tanpa baris i dan kolom j )</div></div>

<div class="card pane" data-pane="kofaktor">
<h3>Kofaktor</h3>
Kofaktor <b>Cᵢⱼ</b> adalah minor yang diberi tanda sesuai posisinya. Tandanya membentuk pola papan catur yang dimulai dari + di pojok kiri-atas.
<div class="formula">Cᵢⱼ = (−1)^(i+j) · Mᵢⱼ</div>
<div class="two"><div>
<table class="checker"><tr><td class="pl">+</td><td class="mi">−</td><td class="pl">+</td></tr><tr><td class="mi">−</td><td class="pl">+</td><td class="mi">−</td></tr><tr><td class="pl">+</td><td class="mi">−</td><td class="pl">+</td></tr></table></div>
<div>Jika (i + j) <b>genap</b> → tanda <b>+</b>.<br>Jika (i + j) <b>ganjil</b> → tanda <b>−</b>.<br><br>Contoh: M₁₂ = −4 dan posisi (1,2) bertanda −, maka C₁₂ = (−1)·(−4) = +4.</div></div>
<div class="note">Kembali ke tab <b>Minor</b>: klik elemen, kalkulator mini di sana juga menampilkan nilai kofaktornya.</div></div>

<div class="card pane" data-pane="perluasan">
<h3>Perluasan (Ekspansi) Kofaktor</h3>
Determinan dihitung dengan mengalikan setiap elemen matriks dengan kofaktornya, lalu menjumlahkan hasilnya. Perhitungan bisa dilakukan dari baris atau kolom mana saja. Supaya lebih mudah, pilih baris atau kolom yang memiliki banyak angka 0
<div class="formula">det(A) = aᵢ₁Cᵢ₁ + aᵢ₂Cᵢ₂ + … + aᵢₙCᵢₙ   (baris ke-i)
det(A) = a₁ⱼC₁ⱼ + a₂ⱼC₂ⱼ + … + aₙⱼCₙⱼ   (kolom ke-j)</div>
<b>Contoh:</b> perluasan sepanjang baris 1 untuk A = [2 1 3; 0 −1 4; 1 2 5]
<div style="margin-top:12px">@include('partials.steps', ['steps' => $kof])</div>
<a class="btn" href="{{ route('det3') }}">Coba baris/kolom lain </a></div>


<div class="card pane" data-pane="adjoin">
<h3>Adjoin</h3>
Adjoin dari A, ditulis <b>adj(A)</b>, adalah <b>transpos dari matriks kofaktor</b>. Langkahnya: hitung semua kofaktor, susun menjadi matriks, lalu tukar posisi baris dan kolomnya.
<div class="formula">adj(A) = Cᵀ   ,   A · adj(A) = det(A) · I</div>
<b>Contoh 2×2:</b> A = [4 7; 2 6]
<div style="margin-top:12px">@include('partials.steps', ['steps' => array_slice($inv2, 2, 4)])</div>
<a class="btn" href="{{ route('inv') }}">Coba di Adjoin &amp; Invers </a></div>

<div class="card pane" data-pane="invers">
<h3>Invers</h3>
Invers A, ditulis <b>A⁻¹</b>, adalah matriks yang bila dikali A menghasilkan identitas: A · A⁻¹ = A⁻¹ · A = I. Invers ada <b>hanya jika det(A) ≠ 0</b> (matriks nonsingular).
<div class="formula">A⁻¹ = (1 / det(A)) · adj(A)</div>
<ul class="tight"><li>Jalan pintas 2×2: untuk A = [a b; c d], A⁻¹ = 1/(ad − bc) · [d −b; −c a].</li><li>det(A⁻¹) = 1 / det(A).</li><li>(AB)⁻¹ = B⁻¹A⁻¹.</li></ul>
<b>Contoh 2×2 :</b> A = [4 7; 2 6]
<div style="margin-top:12px">@include('partials.steps', ['steps' => array_merge(array_slice($inv2, 1, 1), array_slice($inv2, 6))])</div>
<a class="btn" href="{{ route('inv') }}">Hitung invers matriksmu </a></div>
@endsection
