@props(['product'])
<article class="group relative flex flex-col transition">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-square overflow-hidden">
        @if ($url = $product->imageUrl())
            <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain p-3 drop-shadow-[0_14px_14px_rgba(51,85,63,0.18)] transition duration-500 group-hover:scale-105">
        @endif
        @if (! $product->inStock())
            <span class="absolute start-3 top-3 rounded-full bg-forest px-3 py-1 text-xs font-bold text-paper">Sold out</span>
        @elseif ($product->discountPercent() > 0)
            <span class="absolute end-3 top-3 flex size-14 items-center justify-center bg-mustard text-sm font-extrabold text-ink [clip-path:polygon(50%_0,61%_12%,76%_7%,79%_23%,93%_27%,88%_42%,100%_50%,88%_58%,93%_73%,79%_77%,76%_93%,61%_88%,50%_100%,39%_88%,24%_93%,21%_77%,7%_73%,12%_58%,0_50%,12%_42%,7%_27%,21%_23%,24%_7%,39%_12%)]">-{{ $product->discountPercent() }}%</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-1 px-1 pt-4">
        <p class="text-xs text-muted">{{ $product->category->name }}</p>
        <a href="{{ route('products.show', $product) }}" class="line-clamp-2 font-display font-bold leading-snug text-forest no-underline transition hover:text-green">{{ $product->name }}</a>
        @if ($product->review_count)
            <x-stars :value="$product->rating" :count="$product->review_count" />
        @endif
        <div class="mt-auto flex items-end justify-between gap-2 pt-3">
            <x-price :product="$product" />
            @if ($product->inStock())
                <form action="{{ route('cart.add', $product) }}" method="post">
                    @csrf
                    <button aria-label="Add {{ $product->name }} to cart" class="flex size-10 items-center justify-center rounded-md border border-forest/30 text-forest transition hover:border-forest hover:bg-forest hover:text-paper">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
