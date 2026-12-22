<x-layouts.store :title="$product->name" :description="\Illuminate\Support\Str::limit($product->description, 150)">
    <div class="container-store mt-6">
        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <a href="{{ route('home') }}" class="hover:text-ink">Home</a> /
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-ink">{{ $product->category->name }}</a>
        </nav>

        <div class="mt-4 grid gap-10 lg:grid-cols-2">
            {{-- Gallery --}}
            @php($images = $product->imageUrls())
            <div x-data="{ active: 0 }">
                <div class="aspect-square overflow-hidden rounded-3xl">
                    @foreach ($images as $i => $url)
                        <img x-show="active === {{ $i }}" @if ($i) x-cloak @endif src="{{ $url }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-6">
                    @endforeach
                </div>
                @if (count($images) > 1)
                    <div class="mt-3 flex gap-2 overflow-x-auto">
                        @foreach ($images as $i => $url)
                            <button type="button" @click="active = {{ $i }}" :class="active === {{ $i }} ? 'border-ink' : 'border-line'"
                                    class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl border-2 bg-cream" aria-label="Image {{ $i + 1 }}">
                                <img src="{{ $url }}" alt="" class="h-full w-full object-contain p-1">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div>
                @if ($product->brand)
                    <p class="text-sm font-semibold text-brand">{{ $product->brand }}</p>
                @endif
                <h1 class="mt-1 text-3xl font-bold leading-snug">{{ $product->name }}</h1>
                @if ($product->review_count)
                    <a href="#reviews" class="mt-2 inline-block"><x-stars :value="$product->rating" :count="$product->review_count" /></a>
                @endif

                <x-price :product="$product" size="lg" class="mt-5" />

                <p class="mt-2 text-sm {{ $product->stock > 0 && $product->stock <= config('store.low_stock_threshold') ? 'font-semibold text-sale' : 'text-muted' }}">
                    @if (! $product->inStock()) Sold out
                    @elseif ($product->stock <= config('store.low_stock_threshold')) Only {{ $product->stock }} left
                    @else In stock
                    @endif
                </p>

                <p class="mt-6 leading-8 whitespace-pre-line text-ink/80">{{ $product->description }}</p>

                @if ($product->inStock())
                    <form action="{{ route('cart.add', $product) }}" method="post" class="mt-8 flex gap-3">
                        @csrf
                        <label class="sr-only" for="quantity">Quantity</label>
                        <select id="quantity" name="quantity" class="field w-24">
                            @for ($q = 1; $q <= min(\App\Support\Cart::MAX_QTY, $product->stock); $q++)
                                <option value="{{ $q }}">{{ $q }}</option>
                            @endfor
                        </select>
                        <button class="btn-primary flex-1 py-3 text-base">Add to cart</button>
                    </form>
                @endif

                @auth
                    <form action="{{ route('wishlist.toggle', $product) }}" method="post" class="mt-3">
                        @csrf
                        <button class="btn-outline w-full">{{ $inWishlist ? '♥ In your wishlist (click to remove)' : '♡ Add to wishlist' }}</button>
                    </form>
                @endauth

                <dl class="mt-8 divide-y divide-line border-y border-line text-sm">
                    <div class="flex justify-between py-3"><dt class="text-muted">Delivery</dt><dd>2–5 working days</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-muted">Payment</dt><dd>Cash on delivery or online</dd></div>
                    @if ($product->sku)
                        <div class="flex justify-between py-3"><dt class="text-muted">SKU</dt><dd>{{ $product->sku }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Reviews --}}
        <section id="reviews" class="mt-16 grid gap-10 lg:grid-cols-[1fr_360px]">
            <div>
                <x-section-head title="Reviews ({{ $product->review_count }})" />
                @forelse ($product->reviews as $review)
                    <article class="border-b border-line py-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-semibold">{{ $review->author_name }}</p>
                            <time class="text-xs text-muted" datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->translatedFormat('j F Y') }}</time>
                        </div>
                        <x-stars :value="$review->rating" class="mt-1" />
                        @if ($review->comment)
                            <p class="mt-2 text-ink/80">{{ $review->comment }}</p>
                        @endif
                    </article>
                @empty
                    <p class="text-muted">No reviews yet. Be the first to review this piece.</p>
                @endforelse
            </div>

            <div class="h-fit rounded-3xl bg-cream p-5">
                @auth
                    <h3 class="font-semibold">{{ $myReview ? 'Edit your review' : 'Review this piece' }}</h3>
                    <form action="{{ route('reviews.store', $product) }}" method="post" class="mt-4 space-y-4">
                        @csrf
                        <fieldset>
                            <legend class="label">Your rating</legend>
                            <div class="flex flex-row-reverse justify-end gap-1 text-2xl">
                                @for ($i = 5; $i >= 1; $i--)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" @checked(old('rating', $myReview?->rating) == $i) required>
                                        <span class="text-line peer-checked:text-amber-500" aria-label="{{ $i }} stars">★</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating') <p class="error">{{ $message }}</p> @enderror
                        </fieldset>
                        <div>
                            <label class="label" for="comment">Your comment (optional)</label>
                            <textarea id="comment" name="comment" rows="4" class="field">{{ old('comment', $myReview?->comment) }}</textarea>
                        </div>
                        <button class="btn-primary w-full">Post review</button>
                    </form>
                @else
                    <p class="text-sm text-muted">Log in to review this piece.</p>
                    <a href="{{ route('login') }}" class="btn-outline mt-3 w-full">Log in</a>
                @endauth
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="mt-16">
                <x-section-head title="You may also like" />
                <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.store>
