@props(['paginator', 'satuan' => ''])
{{-- "1–10 dari N" + ‹ 1 2 3 … N › (halaman aktif biru). --}}
@php
    $p = $paginator;
    $last = $p->lastPage();
    $cur = $p->currentPage();
    $halaman = collect([1, 2, 3, $cur - 1, $cur, $cur + 1, $last])->filter(fn ($n) => $n >= 1 && $n <= $last)->unique()->sort()->values();
@endphp
<div class="ad-pager">
    <span>{{ $p->total() ? $p->firstItem().'–'.$p->lastItem() : 0 }} dari {{ number_format($p->total(), 0, ',', '.') }}{{ $satuan ? ' '.$satuan : '' }}</span>
    <a href="{{ $p->previousPageUrl() ?? '#' }}" @class(['is-disabled' => $p->onFirstPage()]) aria-label="Sebelumnya">‹</a>
    @foreach ($halaman as $i => $n)
        @if ($i > 0 && $n - $halaman[$i - 1] > 1)<span class="is-gap">…</span>@endif
        <a href="{{ $p->url($n) }}" @class(['is-active' => $n === $cur]) @if ($n === $cur) aria-current="page" @endif>{{ $n }}</a>
    @endforeach
    <a href="{{ $p->nextPageUrl() ?? '#' }}" @class(['is-disabled' => ! $p->hasMorePages()]) aria-label="Berikutnya">›</a>
</div>
