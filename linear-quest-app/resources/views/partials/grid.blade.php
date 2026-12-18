{{-- $n = ukuran tampil, $a = nilai terisi (array), $max = jumlah sel maksimum --}}
<div class="mgrid n{{ $n }}" style="--n:{{ $n }}" id="grid">
@for($i = 0; $i < $max; $i++)@for($j = 0; $j < $max; $j++)<input type="text" inputmode="decimal" autocomplete="off" name="a[{{ $i }}][{{ $j }}]" value="{{ $a[$i][$j] ?? '' }}" aria-label="baris {{ $i + 1 }} kolom {{ $j + 1 }}" class="{{ ($i == 2 || $j == 2) ? 'c3' : '' }}">@endfor @endfor
</div>
