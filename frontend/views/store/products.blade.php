@php
    $heading = $category?->name ?? (! empty($filters['q']) ? 'Results for “'.$filters['q'].'”' : (($filters['sort'] ?? null) === 'discount' ? 'Offers' : 'All furniture'));
    $sorts = ['newest' => 'Newest', 'price-asc' => 'Price: low to high', 'price-desc' => 'Price: high to low', 'rating' => 'Top rated', 'discount' => 'Biggest discount'];
    $currency = \App\Support\Money::config()['symbol'];
@endphp
<x-layouts.store :title="$heading">
    <div class="container-store mt-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold">{{ $heading }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('piece', $products->total()) }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-8 lg:grid-cols-[230px_1fr]">
            <form method="get" class="h-fit space-y-5 rounded-3xl bg-cream p-4 text-sm">
                @if (! empty($filters['q']))
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                @endif

                <div>
                    <label class="label" for="category">Category</label>
                    <select id="category" name="category" class="field">
                        <option value="">All categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected($category?->id === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <fieldset>
                    <legend class="label">Price ({{ $currency }})</legend>
                    <div class="flex gap-2">
                        <input name="min" type="number" min="0" value="{{ $filters['min'] ?? '' }}" placeholder="Min" class="field" aria-label="Minimum price">
                        <input name="max" type="number" min="0" value="{{ $filters['max'] ?? '' }}" placeholder="Max" class="field" aria-label="Maximum price">
                    </div>
                </fieldset>

                <div>
                    <label class="label" for="sort">Sort by</label>
                    <select id="sort" name="sort" class="field">
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'newest') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button class="btn-primary flex-1">Apply</button>
                    <a href="{{ route('products.index') }}" class="btn-outline">Clear</a>
                </div>
            </form>

            <div>
                @if ($products->isEmpty())
                    <div class="rounded-2xl border border-dashed border-line p-12 text-center">
                        <p class="text-lg font-semibold">No furniture matches these filters</p>
                        <p class="mt-1 text-muted">Try another search or clear the filters.</p>
                        <a href="{{ route('products.index') }}" class="btn-outline mt-4">View all furniture</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-4">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.store>
