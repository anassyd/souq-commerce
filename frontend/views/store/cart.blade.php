@php($money = \App\Support\Money::class)
@php($rules = $money::config()['shipping'])
<x-layouts.store title="Cart">
    <div class="container-store mt-8">
        <h1 class="text-3xl font-bold">Your cart</h1>

        @if ($lines->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-line p-12 text-center">
                <p class="text-lg font-semibold">Your cart is empty</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-4">Start shopping</a>
            </div>
        @else
            <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_340px]">
                <ul class="divide-y divide-line rounded-3xl bg-cream">
                    @foreach ($lines as $line)
                        <li class="flex gap-4 p-4">
                            <a href="{{ route('products.show', $line->product) }}" class="h-24 w-24 shrink-0 rounded border border-line">
                                <img src="{{ $line->product->imageUrl() }}" alt="" class="h-full w-full object-contain p-1">
                            </a>
                            <div class="flex flex-1 flex-col gap-2">
                                <div class="flex justify-between gap-3">
                                    <a href="{{ route('products.show', $line->product) }}" class="font-medium hover:underline">{{ $line->product->name }}</a>
                                    <p class="whitespace-nowrap font-semibold">{{ $money::format($line->total) }}</p>
                                </div>
                                <p class="text-sm text-muted">{{ $money::format($line->unit) }} each</p>
                                <div class="mt-auto flex items-center gap-3">
                                    <form action="{{ route('cart.update', $line->product) }}" method="post" x-data>
                                        @csrf @method('PATCH')
                                        <label class="sr-only" for="qty-{{ $line->product->id }}">Quantity</label>
                                        <select id="qty-{{ $line->product->id }}" name="quantity" @change="$el.form.submit()" class="rounded-2xl border border-line px-2 py-1 text-sm">
                                            @for ($q = 1; $q <= min(\App\Support\Cart::MAX_QTY, max($line->product->stock, $line->quantity)); $q++)
                                                <option value="{{ $q }}" @selected($q === $line->quantity)>{{ $q }}</option>
                                            @endfor
                                        </select>
                                        <noscript><button class="text-sm underline">Update</button></noscript>
                                    </form>
                                    <form action="{{ route('cart.remove', $line->product) }}" method="post">
                                        @csrf @method('DELETE')
                                        <button class="text-sm text-muted underline hover:text-red-700">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <aside class="h-fit rounded-3xl bg-cream p-5">
                    <h2 class="text-lg font-semibold">Order summary</h2>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd>{{ $money::format($subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-muted">Shipping</dt><dd>{{ $shipping ? 'From '.$money::format(min($rules['fee'], $rules['near_fee'])) : 'Free' }}</dd></div>
                    </dl>
                    @if ($shipping)
                        @php($left = $rules['free_over'] - $subtotal)
                        <p class="mt-3 rounded bg-paper p-2 text-xs text-muted">Add {{ $money::format($left) }} more for free shipping.</p>
                    @endif
                    <a href="{{ route('checkout.show') }}" class="btn-primary mt-5 w-full py-3">Checkout</a>
                    <a href="{{ route('products.index') }}" class="mt-3 block text-center text-sm text-muted hover:text-ink">Continue shopping</a>
                </aside>
            </div>
        @endif
    </div>
</x-layouts.store>
