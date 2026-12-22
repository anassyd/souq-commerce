<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' | ' : '' }}{{ config('store.name') }}</title>
    <meta name="description" content="{{ $description ?? 'Furniture and decor for home and office: sofas, chairs, tables, lighting and decor, delivered across Saudi Arabia.' }}">
    {{-- Paths are relative to the frontend folder (Vite's root). --}}
    @fonts
    @vite(['css/app.css', 'js/app.js'])
</head>
<body class="flex min-h-screen flex-col">

<header class="sticky top-0 z-40 border-b border-line bg-paper/95 backdrop-blur" x-data="{ search: false }">
    <div class="container-store flex h-20 items-center gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-2xl font-extrabold text-forest">
            <svg class="text-mustard" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 2 11h3v10h5v-6h4v6h5V11h3z"/></svg>
            {{ config('store.name') }}
        </a>

        <nav aria-label="Main" class="mx-auto hidden items-center gap-9 text-sm font-medium lg:flex">
            <a href="{{ route('home') }}" @class(['relative py-2', 'text-forest font-bold after:absolute after:inset-x-1/4 after:-bottom-1 after:h-0.5 after:rounded after:bg-mustard' => request()->routeIs('home'), 'text-ink/80 hover:text-forest' => ! request()->routeIs('home')])>Home</a>
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <button @click="open = !open" :aria-expanded="open" class="flex items-center gap-1 py-2 text-ink/80 hover:text-forest">
                    Shop
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-cloak x-show="open" x-transition class="absolute start-1/2 top-12 grid w-[30rem] -translate-x-1/2 grid-cols-2 gap-1 rounded-xl border border-line bg-paper p-3 shadow-xl shadow-forest/10">
                    @foreach ($navCategories as $cat)
                        <a href="{{ route('products.index', ['category' => $cat['slug']]) }}" class="rounded-lg px-4 py-2.5 hover:bg-cream">{{ $cat['name'] }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="col-span-2 mt-1 rounded-lg bg-forest px-4 py-2.5 text-center font-bold text-paper">All furniture</a>
                </div>
            </div>
            <a href="{{ route('products.index', ['sort' => 'discount']) }}" @class(['relative py-2', 'text-forest font-bold after:absolute after:inset-x-1/4 after:-bottom-1 after:h-0.5 after:rounded after:bg-mustard' => request('sort') === 'discount', 'text-ink/80 hover:text-forest' => request('sort') !== 'discount'])>
                Offers <span class="absolute -top-0.5 -end-2 size-1.5 rounded-full bg-mustard"></span>
            </a>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="py-2 text-ink/80 hover:text-forest">New in</a>
        </nav>

        <div class="ms-auto flex items-center gap-1 lg:ms-0">
            <form action="{{ route('products.index') }}" method="get" role="search" class="hidden items-center border-b border-forest/30 focus-within:border-forest xl:flex">
                <label class="sr-only" for="q">Search</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Search furniture" class="w-40 bg-transparent py-2 text-sm outline-none placeholder:text-muted">
                <button aria-label="Search" class="p-1 text-forest"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg></button>
            </form>
            <button type="button" @click="search = !search; $nextTick(() => search && $refs.q.focus())" :aria-expanded="search" aria-label="Search"
                    class="flex size-11 items-center justify-center rounded-full text-forest hover:bg-cream xl:hidden">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </button>

            @if (count(config('store.countries')) > 1)
            <form action="{{ route('country') }}" method="post" x-data>
                @csrf
                <label class="sr-only" for="country">Country</label>
                <select id="country" name="country" @change="$el.form.submit()" class="h-11 cursor-pointer rounded-md border border-line bg-paper px-3 text-sm">
                    @foreach (config('store.countries') as $code => $c)
                        <option value="{{ $code }}" @selected($code === $currentCountry)>{{ $c['name'] }} · {{ $c['symbol'] }}</option>
                    @endforeach
                </select>
            </form>
            @endif

            @auth
                <a href="{{ route('wishlist.index') }}" aria-label="Wishlist" class="hidden size-11 items-center justify-center rounded-full text-forest hover:bg-cream sm:flex">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/></svg>
                </a>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                    <button @click="open = !open" :aria-expanded="open" aria-label="My account" class="flex size-11 items-center justify-center rounded-full text-forest hover:bg-cream">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                    </button>
                    <div x-cloak x-show="open" x-transition class="absolute end-0 top-13 w-56 rounded-xl border border-line bg-paper p-2 text-sm shadow-xl shadow-forest/10">
                        <p class="truncate px-4 py-2 text-xs text-muted">{{ auth()->user()->name }}</p>
                        <a href="{{ route('account.orders') }}" class="block rounded-lg px-4 py-2.5 hover:bg-cream">My orders</a>
                        <a href="{{ route('wishlist.index') }}" class="block rounded-lg px-4 py-2.5 hover:bg-cream">Wishlist</a>
                        @if (auth()->user()->isAdmin())
                            <a href="/admin" class="block rounded-lg px-4 py-2.5 hover:bg-cream">Admin panel</a>
                        @endif
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button class="block w-full rounded-lg px-4 py-2.5 text-start hover:bg-cream">Log out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" aria-label="Log in" class="flex size-11 items-center justify-center rounded-full text-forest hover:bg-cream">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" aria-label="Cart" class="relative flex size-11 items-center justify-center rounded-full text-forest hover:bg-cream">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 8h14l-1.2 12H6.2z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                @if ($cartCount)
                    <span class="absolute top-1 end-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-mustard px-1 text-[11px] font-bold text-ink">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </div>

    <div x-cloak x-show="search" x-transition class="container-store pb-4 xl:hidden">
        <form action="{{ route('products.index') }}" method="get" role="search" class="flex gap-2">
            <label class="sr-only" for="q-mobile">Search</label>
            <input id="q-mobile" x-ref="q" name="q" value="{{ request('q') }}" placeholder="Search furniture" class="field">
            <button class="btn-primary">Search</button>
        </form>
    </div>

    <nav aria-label="Categories" class="lg:hidden">
        <ul class="container-store flex gap-2 overflow-x-auto pb-3 text-sm">
            <li><a href="{{ route('products.index', ['sort' => 'discount']) }}" class="block whitespace-nowrap rounded-full bg-mustard px-4 py-2 font-bold">Offers</a></li>
            @foreach ($navCategories as $cat)
                <li><a href="{{ route('products.index', ['category' => $cat['slug']]) }}" class="block whitespace-nowrap rounded-full border border-line px-4 py-2">{{ $cat['name'] }}</a></li>
            @endforeach
        </ul>
    </nav>
</header>

{{-- Flash messages --}}
<div class="container-store">
    @foreach (['success' => 'bg-sage/30 text-forest-dark', 'error' => 'bg-red-50 text-red-900'] as $key => $classes)
        @if (session($key))
            <p role="status" class="mt-4 rounded-lg px-5 py-3.5 text-sm font-medium {{ $classes }}">{{ session($key) }}</p>
        @endif
    @endforeach
    @if (session('cart_added'))
        <div role="status" class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg bg-forest px-5 py-3.5 text-sm text-paper">
            <span>“{{ session('cart_added') }}” was added to your cart.</span>
            <a href="{{ route('cart.index') }}" class="rounded-md bg-mustard px-4 py-1.5 font-bold text-ink">View cart</a>
        </div>
    @endif
</div>

<main class="flex-1">
    {{ $slot }}
</main>

<footer class="mt-24 border-t border-line bg-cream text-sm text-muted">
    <div class="container-store grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]">
        <div>
            <p class="flex items-center gap-2 font-display text-2xl font-extrabold text-forest">
                <svg class="text-mustard" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3 2 11h3v10h5v-6h4v6h5V11h3z"/></svg>
                {{ config('store.name') }}
            </p>
            <p class="mt-4 max-w-xs leading-relaxed">Furniture and decor for home and office, with clear prices in SAR and delivery across Saudi Arabia.</p>
        </div>
        <div>
            <p class="font-bold text-forest">Shop</p>
            <ul class="mt-4 space-y-2.5">
                <li><a href="{{ route('products.index') }}" class="hover:text-forest">All furniture</a></li>
                <li><a href="{{ route('products.index', ['sort' => 'discount']) }}" class="hover:text-forest">Offers</a></li>
                <li><a href="{{ route('products.index', ['sort' => 'newest']) }}" class="hover:text-forest">New in</a></li>
            </ul>
        </div>
        <div>
            <p class="font-bold text-forest">Your account</p>
            <ul class="mt-4 space-y-2.5">
                <li><a href="{{ route('account.orders') }}" class="hover:text-forest">My orders</a></li>
                <li><a href="{{ route('wishlist.index') }}" class="hover:text-forest">Wishlist</a></li>
                <li><a href="{{ route('cart.index') }}" class="hover:text-forest">Cart</a></li>
            </ul>
        </div>
        <div>
            <p class="font-bold text-forest">Payment</p>
            <p class="mt-4 leading-relaxed">Cash on delivery, mada, Visa and Mastercard, Apple Pay, STC Pay, Tabby and Tamara.</p>
        </div>
    </div>
    <p class="border-t border-line py-5 text-center text-xs">© {{ date('Y') }} {{ config('store.name') }}</p>
</footer>
</body>
</html>
