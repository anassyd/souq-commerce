@props(['product', 'size' => 'md'])
@php($off = $product->discountPercent())
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline gap-x-2']) }}>
    <span class="font-display text-forest {{ $size === 'lg' ? 'text-4xl font-extrabold' : 'text-lg font-bold' }}">{{ \App\Support\Money::price($product->price) }}</span>
    @if ($off > 0)
        <span class="text-sm text-muted line-through">{{ \App\Support\Money::price($product->compare_at_price) }}</span>
        @if ($size === 'lg')
            <span class="rounded-md bg-mustard px-2.5 py-0.5 text-sm font-bold text-ink">−{{ $off }}%</span>
        @endif
    @endif
</div>
