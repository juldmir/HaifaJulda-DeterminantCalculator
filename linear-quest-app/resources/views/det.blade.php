@extends('layout')
@section('title', 'Kalkulator ' . $n . '×' . $n)
@section('content')
<h1>Kalkulator {{ $n }}×{{ $n }}</h1>
<p class="sub">{{ $n == 2 ? 'Determinan dengan rumus langsung atau kofaktor' : 'Determinan dengan Sarrus atau kofaktor' }}</p>
<form method="post" class="card" data-sample='@json($sample)' action="{{ route('det' . $n) }}">@csrf
<div class="opts"><div><label for="method">Metode</label>
<select name="method" id="method">
@if($n == 2)<option value="langsung" @selected($method == 'langsung')>Rumus langsung (ad − bc)</option>@else<option value="sarrus" @selected($method == 'sarrus')>Sarrus</option>@endif
<option value="kofaktor" @selected($method == 'kofaktor')>Ekspansi kofaktor</option></select></div>
<div class="opts kof" id="kofopts" style="margin:0" @if($method != 'kofaktor') hidden @endif>
<div><label for="axis">Perluas sepanjang</label><select name="axis" id="axis"><option value="baris" @selected($axis == 'baris')>Baris</option><option value="kolom" @selected($axis == 'kolom')>Kolom</option></select></div>
<div><label for="idx">Nomor</label><select name="idx" id="idx">@for($k = 1; $k <= $n; $k++)<option value="{{ $k }}" @selected($idx == $k)>{{ $k }}</option>@endfor</select></div></div></div>
<label style="font-size:12px;font-weight:800;color:var(--navy);display:block;margin-bottom:6px">Matriks A</label>
@include('partials.grid', ['n' => $n, 'max' => $n, 'a' => $a])
<div class="hint">Bisa bilangan bulat, desimal, atau pecahan seperti <code>1/2</code>.</div>
<div class="actions"><button type="submit">Hitung </button><button type="button" class="ghost" data-act="rand">🎲 Acak</button><button type="button" class="ghost" data-act="sample">↺ Contoh</button></div>
</form>
@isset($error)<div class="err" id="hasil">⚠️ {{ $error }}</div>@endisset
@isset($res)
<div class="card" id="hasil"><span class="ans">det(A) = {{ \App\Services\LinearAlgebra::h($res['det']) }}</span>
<span class="badge {{ $res['singular'] ? 'bad' : '' }}">{{ $res['singular'] ? 'Singular — tidak punya invers' : 'Nonsingular — punya invers' }}</span>
@unless($res['singular'])
<form method="post" action="{{ route('inv') }}" style="margin-top:12px">@csrf<input type="hidden" name="n" value="{{ $n }}">@foreach($res['A'] as $i => $row)@foreach($row as $j => $v)<input type="hidden" name="a[{{ $i }}][{{ $j }}]" value="{{ \App\Services\LinearAlgebra::f($v) }}">@endforeach @endforeach<button class="ghost" style="margin:0"> Cari invers matriks ini </button></form>
@endunless</div>
<div class="card"><h3>Langkah perhitungan</h3>@include('partials.steps', ['steps' => $res['steps']])</div>
@endisset
@endsection
