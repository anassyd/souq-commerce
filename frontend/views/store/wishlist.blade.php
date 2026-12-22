<x-layouts.store title="Wishlist">
    <div class="container-store mt-8">
        <h1 class="text-3xl font-bold">Wishlist</h1>

        @if ($products->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-line p-12 text-center">
                <p class="text-lg font-semibold">Your wishlist is empty</p>
                <p class="mt-1 text-muted">Tap “Add to wishlist” on any piece to save it here.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-4">Browse furniture</a>
            </div>
        @else
            <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                    <div>
                        <x-product-card :product="$product" />
                        <form action="{{ route('wishlist.toggle', $product) }}" method="post" class="mt-2">
                            @csrf
                            <button class="w-full text-sm text-muted underline hover:text-red-700">Remove from wishlist</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.store>
