<div class="mx">@if(!empty($s['label']))<div class="lb">{{ $s['label'] }}</div>@endif
<table>@foreach($s['m'] as $i => $row)<tr>@foreach($row as $j => $v)<td class="{{ $s['cls']["$i,$j"] ?? '' }} {{ ($s['sep'] ?? null) === $j ? 'sepl' : '' }}">{{ \App\Services\LinearAlgebra::h($v) }}</td>@endforeach</tr>@endforeach</table></div>
