@extends('layout')
@section('title','Adjoin & Invers')
@section('content')
<h1>Adjoin &amp; Invers</h1>
<p class="sub">Hitung adj(A) dan A⁻¹ untuk matriks 2×2 atau 3×3</p>
<form method="post" class="card" id="invform" data-sample='@json($sample)' action="{{ route('inv') }}">@csrf
<div class="size"><label><input type="radio" name="n" value="2" @checked($n == 2)><span>2 × 2</span></label><label><input type="radio" name="n" value="3" @checked($n == 3)><span>3 × 3</span></label></div><br>
<label style="font-size:12px;font-weight:800;color:var(--navy);display:block;margin-bottom:6px">Matriks A</label>
@include('partials.grid', ['n' => $n, 'max' => 3, 'a' => $a])
<div class="hint"> </div>
<div class="actions"><button type="submit">Hitung </button><button type="button" class="ghost" data-act="rand">🎲 Acak</button><button type="button" class="ghost" data-act="sample">↺ Contoh</button></div>
</form>
@isset($error)<div class="err" id="hasil">⚠️ {{ $error }}</div>@endisset
@isset($res)
<div class="card" id="hasil"><span class="ans">det(A) = {{ \App\Services\LinearAlgebra::h($res['det']) }}</span>
<span class="badge {{ $res['singular'] ? 'bad' : '' }}">{{ $res['singular'] ? 'Singular — invers tidak ada' : 'Nonsingular — invers ada' }}</span>
<div class="mats" style="margin-top:14px">
@include('partials.matrix', ['s' => ['m' => $res['adj'], 'label' => 'adj(A)', 'cls' => [], 'sep' => null]])
@unless($res['singular'])@include('partials.matrix', ['s' => ['m' => $res['inv'], 'label' => 'A⁻¹', 'cls' => [], 'sep' => null]])@endunless</div></div>
<div class="card"><h3>Langkah perhitungan</h3>@include('partials.steps', ['steps' => $res['steps']])</div>
@endisset
@endsection
