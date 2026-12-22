@props(['value' => 0, 'count' => null])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 text-sm']) }}>
    <span class="text-amber-500" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++){{ $value >= $i - 0.25 ? '★' : '☆' }}@endfor
    </span>
    <span class="sr-only">Rated {{ number_format($value, 1) }} out of 5</span>
    @if (! is_null($count))
        <span class="text-muted">({{ $count }})</span>
    @endif
</span>
