@foreach($steps as $st)
<div class="stp"><div class="num">{{ $loop->iteration }}</div><div>
<b>{{ $st['t'] }}</b>
@if($st['text'])<p>{{ $st['text'] }}</p>@endif
@if(count($st['mats']))<div class="mats">@foreach($st['mats'] as $s)@include('partials.matrix', ['s' => $s])@endforeach</div>@endif
@if($st['eq'])<pre class="eq">{{ $st['eq'] }}</pre>@endif
</div></div>
@endforeach
