@php
    use App\Support\Money;

    $starburst = '[clip-path:polygon(50%_0,61%_12%,76%_7%,79%_23%,93%_27%,88%_42%,100%_50%,88%_58%,93%_73%,79%_77%,76%_93%,61%_88%,50%_100%,39%_88%,24%_93%,21%_77%,7%_73%,12%_58%,0_50%,12%_42%,7%_27%,21%_23%,24%_7%,39%_12%)]';
@endphp
<x-layouts.store>
    {{-- Hero: headline on one side, a forest-green shape holding the furniture on the other --}}
    <section class="relative overflow-hidden">
        <svg class="pointer-events-none absolute inset-y-0 right-0 hidden h-full w-[58%] -scale-x-100 lg:block" viewBox="0 0 700 640" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 0h520C600 40 650 120 610 230 575 330 470 360 430 450 395 530 420 600 470 640H0z" fill="#33553f"/>
            <path d="M560 0c70 70 90 160 40 250-45 80-140 120-165 210-20 75 15 140 70 180" fill="none" stroke="#33553f" stroke-opacity=".25" stroke-width="1.5"/>
        </svg>

        <div class="container-store relative grid min-h-[620px] items-center gap-10 py-12 lg:grid-cols-2 lg:py-0">
            <div class="relative z-10 lg:pe-8">
                <h1 class="font-latin text-[2.9rem] leading-[1.02] font-extrabold tracking-tight text-forest uppercase sm:text-7xl lg:text-[4.75rem] xl:text-[5.25rem]">Furniture<br>made for<br>your home</h1>
                <p class="mt-7 max-w-md text-lg leading-relaxed text-muted">Sofas, chairs, tables and lighting chosen with care. Clear prices in SAR and delivery across the Kingdom.</p>
                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}" class="btn-mustard h-14 px-9 text-base font-semibold">Shop the collection</a>
                    <a href="{{ route('products.index', ['sort' => 'discount']) }}" class="btn-outline h-14 px-7 text-base font-semibold">Offers</a>
                </div>
                <svg class="mt-12 hidden text-forest/50 lg:block" width="18" height="30" viewBox="0 0 18 30" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="1" y="1" width="16" height="26" rx="8"/><path d="M9 7v5"/></svg>
            </div>

            <div class="relative h-[380px] sm:h-[460px] lg:h-[620px]">
                <div class="absolute inset-0 rounded-[40%_60%_55%_45%/50%_45%_55%_50%] bg-forest lg:hidden"></div>

                @if ($pendant && ($pendantImg = $pendant->imageUrls()[1] ?? $pendant->imageUrl()))
                    <a href="{{ route('products.show', $pendant) }}" class="absolute top-0 right-[7%] z-10 hidden w-20 lg:block" aria-label="{{ $pendant->name }}">
                        <span class="mx-auto block h-8 w-px bg-paper/50"></span>
                        <img src="{{ $pendantImg }}" alt="" class="w-full">
                    </a>
                @endif

                @if ($heroImage)
                    <img src="{{ $heroImage }}" alt="{{ $heroProduct?->name }}" class="absolute inset-x-0 bottom-[12%] z-10 mx-auto max-h-[50%] w-[88%] object-contain drop-shadow-[0_30px_25px_rgba(0,0,0,0.35)]">
                @endif

                @if ($heroProduct)
                    <a href="{{ route('products.show', $heroProduct) }}" aria-label="View {{ $heroProduct->name }}"
                       class="absolute bottom-[20%] right-[5%] z-20 flex size-10 items-center justify-center rounded-full bg-paper/40 text-paper ring-4 ring-paper/20 backdrop-blur transition hover:bg-paper hover:text-forest">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </a>
                @endif

                @if ($dealOfTheDay && $dealOfTheDay->discountPercent())
                    <a href="{{ route('products.show', $dealOfTheDay) }}" class="absolute top-[12%] left-[6%] z-20 flex size-24 -rotate-12 flex-col items-center justify-center bg-mustard text-center leading-none text-ink {{ $starburst }} sm:size-28">
                        <span class="font-latin text-2xl font-extrabold">{{ $dealOfTheDay->discountPercent() }}%</span>
                        <span class="mt-1 font-latin text-xs font-bold tracking-widest">OFF</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Categories: a short intro, then one photo tile per category (scrolls sideways when there are many) --}}
    <section class="container-store mt-24 grid items-center gap-10 lg:grid-cols-[17rem_1fr]">
        <div>
            <h2 class="text-3xl leading-tight font-extrabold text-forest sm:text-4xl">Curated for<br class="hidden lg:block"> every room</h2>
            <p class="mt-4 leading-relaxed text-muted">Pieces chosen for comfort, quality and everyday living.</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center gap-2 font-semibold text-forest underline decoration-mustard decoration-2 underline-offset-8 hover:text-green">
                View all furniture
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </a>
        </div>
        <ul class="flex snap-x gap-4 overflow-x-auto pb-2 lg:gap-5">
            @foreach ($categories as $category)
                <li class="w-[70%] shrink-0 snap-start sm:w-[calc((100%-2rem)/3)] lg:w-[calc((100%-2.5rem)/3)]">
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group block">
                        <div class="aspect-[4/3] overflow-hidden rounded-3xl bg-cream">
                            @if ($url = $category->imageUrl())
                                <img src="{{ $url }}" alt="" loading="lazy" class="h-full w-full object-contain p-6 drop-shadow-[0_14px_14px_rgba(51,85,63,0.18)] transition duration-500 group-hover:scale-105">
                            @endif
                        </div>
                        <div class="mt-4 flex items-center justify-between gap-3 px-1">
                            <div>
                                <p class="font-bold text-ink group-hover:text-forest">{{ $category->name }}</p>
                                <p class="mt-0.5 text-xs text-mustard-ink">{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('piece', $category->products_count) }}</p>
                            </div>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full border border-forest/25 text-forest transition group-hover:border-forest group-hover:bg-forest group-hover:text-paper" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </span>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Featured piece: green block, product breaking out of an inner panel --}}
    @if ($dealOfTheDay)
        <section class="container-store mt-32">
            <div class="relative grid items-center gap-10 rounded-2xl bg-forest px-6 pb-12 text-paper sm:px-12 lg:grid-cols-2 lg:pb-0">
                <div class="relative order-last mt-2 h-64 sm:h-80 lg:order-none lg:-mt-28 lg:h-[24rem]">
                    <div class="absolute inset-x-6 top-0 bottom-10 rounded-xl bg-green lg:inset-x-10"></div>
                    <img src="{{ $dealOfTheDay->imageUrl() }}" alt="{{ $dealOfTheDay->name }}" class="absolute inset-0 m-auto max-h-[88%] w-[68%] object-contain drop-shadow-[0_25px_20px_rgba(0,0,0,0.35)]">
                    <span class="absolute -top-4 right-2 flex size-24 rotate-12 items-center justify-center bg-mustard font-display text-lg font-extrabold text-ink {{ $starburst }}">Sale</span>
                </div>
                <div class="py-4 lg:py-16">
                    <p class="text-sm font-bold text-paper/90"><span class="me-2 inline-block size-2 rounded-full bg-mustard"></span>Piece of the week · {{ $dealOfTheDay->discountPercent() }}% off</p>
                    <h2 class="mt-3 text-3xl leading-snug font-extrabold sm:text-4xl">{{ $dealOfTheDay->name }}</h2>
                    <p class="mt-4 max-w-md leading-loose text-paper/80">{{ \Illuminate\Support\Str::limit(strtok($dealOfTheDay->description, "\n"), 170) }}</p>
                    <p class="mt-6 flex items-baseline gap-3">
                        <span class="font-display text-4xl font-extrabold text-mustard">{{ Money::price($dealOfTheDay->price) }}</span>
                        <s class="text-paper/60">{{ Money::price($dealOfTheDay->compare_at_price) }}</s>
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <form action="{{ route('cart.add', $dealOfTheDay) }}" method="post">
                            @csrf
                            <button class="btn-mustard h-13 px-8">Add to cart</button>
                        </form>
                        <a href="{{ route('products.show', $dealOfTheDay) }}" class="btn h-13 border border-paper/40 px-7 text-paper hover:border-paper">Details</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Products, in tabs --}}
    {{-- Materials: close-ups cut from the product photos (backend/public/images/materials) --}}
    <section class="container-store mt-24">
        <div class="grid items-center gap-10 overflow-hidden rounded-[2.5rem] bg-cream p-6 sm:p-10 lg:grid-cols-2 lg:gap-16 lg:p-14">
            <div class="grid grid-cols-3 grid-rows-2 gap-3 sm:gap-4">
                @foreach ([['velvet', 'Velvet', 'row-span-2'], ['boucle', 'Bouclé', ''], ['walnut', 'Walnut', ''], ['travertine', 'Travertine', ''], ['mustard-velvet', 'Tufting', '']] as [$file, $label, $span])
                    <figure class="relative overflow-hidden rounded-2xl {{ $span }} {{ $span ? '' : 'aspect-square' }}">
                        <img src="{{ asset('images/materials/'.$file.'.webp') }}" alt="" loading="lazy" class="h-full w-full object-cover">
                        <figcaption class="absolute bottom-2 left-2 rounded-full bg-paper/90 px-2.5 py-1 text-[11px] whitespace-nowrap font-semibold text-forest">{{ $label }}</figcaption>
                    </figure>
                @endforeach
            </div>
            <div>
                <p class="text-xs font-semibold tracking-wider text-mustard-ink uppercase">Materials</p>
                <h2 class="mt-3 text-3xl leading-tight font-extrabold text-forest sm:text-4xl">Made from materials<br class="hidden sm:block"> that last</h2>
                <p class="mt-4 max-w-md leading-relaxed text-muted">Soft velvet and bouclé, solid walnut and natural travertine: chosen to feel good every day and age beautifully in your home.</p>
                <ul class="mt-6 space-y-2.5 text-sm text-ink">
                    @foreach (['Soft upholstery with deep button tufting', 'Walnut and oak legs and bases', 'Natural stone and brass details'] as $point)
                        <li class="flex items-center gap-3"><span class="size-1.5 shrink-0 rounded-full bg-mustard"></span>{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('products.index') }}" class="btn-mustard mt-8 h-12 px-7">Explore the collection</a>
            </div>
        </div>
    </section>

    @php
        $tabs = collect([
            ['key' => 'featured', 'label' => 'Featured', 'items' => $featured, 'href' => route('products.index')],
            ['key' => 'deals', 'label' => 'Offers', 'items' => $deals, 'href' => route('products.index', ['sort' => 'discount'])],
            ['key' => 'newest', 'label' => 'New in', 'items' => $newest, 'href' => route('products.index', ['sort' => 'newest'])],
        ])->filter(fn ($t) => $t['items']->isNotEmpty())->values();
    @endphp
    @if ($tabs->isNotEmpty())
        <section class="container-store mt-24" x-data="{ tab: '{{ $tabs[0]['key'] }}' }">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
                <h2 class="text-3xl font-extrabold text-forest sm:text-4xl">This week’s picks</h2>
                <div class="flex gap-6 border-b border-line" role="tablist" aria-label="Products">
                    @foreach ($tabs as $t)
                        <button type="button" role="tab" @click="tab = '{{ $t['key'] }}'" :aria-selected="tab === '{{ $t['key'] }}'"
                                :class="tab === '{{ $t['key'] }}' ? 'text-forest border-mustard' : 'text-muted border-transparent hover:text-forest'"
                                class="-mb-px min-h-11 border-b-2 px-1 text-sm font-bold transition">{{ $t['label'] }}</button>
                    @endforeach
                </div>
            </div>
            @foreach ($tabs as $t)
                <div role="tabpanel" x-show="tab === '{{ $t['key'] }}'" @if (! $loop->first) x-cloak @endif>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-10 sm:grid-cols-3 lg:grid-cols-4 lg:gap-x-6 lg:gap-y-12">
                        @foreach ($t['items']->take(8) as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <div class="mt-10 text-center">
                        <a href="{{ $t['href'] }}" class="btn-outline h-12 px-8">View all furniture</a>
                    </div>
                </div>
            @endforeach
        </section>
    @endif

    {{-- Promise band --}}
    <section class="container-store mt-24">
        <div class="grid gap-8 rounded-2xl bg-cream p-8 sm:grid-cols-3 sm:p-10">
            @foreach ([
                ['Delivery across the Kingdom', 'Shipping for your region is shown before you confirm.', '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>'],
                ['Cash on delivery', 'Or pay with mada, Apple Pay and cards.', '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>'],
                [$installments ? 'Split it with Tabby or Tamara' : 'Your piece is reserved', $installments ? 'Pay in instalments with no interest.' : 'We reserve your piece the moment you order.', '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
            ] as [$heading, $text, $icon])
                <div class="flex gap-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-forest text-mustard">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">{!! $icon !!}</svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-forest">{{ $heading }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-muted">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.store>
