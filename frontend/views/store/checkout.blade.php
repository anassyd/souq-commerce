@php($money = \App\Support\Money::class)
@php($rules = $country['shipping'])
<x-layouts.store title="Checkout">
    <div class="container-store mt-8">
        <h1 class="text-3xl font-bold">Checkout</h1>
        <p class="mt-1 text-sm text-muted">We deliver within {{ $country['flag'] }} {{ $country['name'] }}.</p>

        @error('cart')
            <p class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ $message }} <a href="{{ route('cart.index') }}" class="font-semibold underline">Go to cart</a></p>
        @enderror

        <form action="{{ route('checkout.store') }}" method="post" class="mt-6 grid gap-8 lg:grid-cols-[1fr_380px]"
              x-data="{ region: @js(old('region', '')), near: @js($rules['near_regions']), sending: false }" @submit="sending = true">
            @csrf
            <div class="space-y-8">
                <section class="rounded-3xl bg-cream p-5">
                    <h2 class="text-lg font-semibold">Delivery details</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="label" for="customer_name">Full name</label>
                            <input id="customer_name" name="customer_name" value="{{ old('customer_name', $user?->name) }}" required autocomplete="name" class="field">
                            @error('customer_name') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="customer_phone">Mobile number</label>
                            <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone', $user?->phone) }}" required autocomplete="tel" placeholder="{{ $country['phone_prefix'] }}" class="field">
                            @error('customer_phone') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="customer_email">Email (optional)</label>
                            <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $user?->email) }}" autocomplete="email" class="field">
                            @error('customer_email') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="region">{{ $country['region_label'] }}</label>
                            <select id="region" name="region" x-model="region" required class="field">
                                <option value="">Choose</option>
                                @foreach ($country['regions'] as $region)
                                    <option value="{{ $region }}">{{ $region }}</option>
                                @endforeach
                            </select>
                            @error('region') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="city">City / district</label>
                            <input id="city" name="city" value="{{ old('city') }}" required autocomplete="address-level2" class="field">
                            @error('city') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="address">Full address</label>
                            <input id="address" name="address" value="{{ old('address') }}" required autocomplete="street-address" placeholder="Street, building number, floor, apartment, landmark" class="field">
                            @error('address') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="notes">Notes (optional)</label>
                            <textarea id="notes" name="notes" rows="2" class="field">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl bg-cream p-5">
                    <h2 class="text-lg font-semibold">Payment method</h2>
                    @error('payment_method') <p class="error">{{ $message }}</p> @enderror
                    <div class="mt-4 space-y-2">
                        @forelse ($methods as $key => $method)
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-line p-4 has-[:checked]:border-brand has-[:checked]:bg-brand/5">
                                <input type="radio" name="payment_method" value="{{ $key }}" required class="mt-1 accent-[var(--color-brand)]" @checked(old('payment_method', array_key_first($methods)) === $key)>
                                <span>
                                    <span class="block font-semibold">{{ $method->label() }}</span>
                                    @if ($method->hint())
                                        <span class="block text-sm text-muted">{{ $method->hint() }}</span>
                                    @endif
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-red-700">No payment methods are available right now.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <aside class="h-fit space-y-4 rounded-3xl bg-cream p-5 lg:sticky lg:top-28">
                <h2 class="text-lg font-semibold">Your order</h2>
                <ul class="divide-y divide-line text-sm">
                    @foreach ($lines as $line)
                        <li class="flex items-center gap-3 py-2">
                            <img src="{{ $line->product->imageUrl() }}" alt="" class="h-12 w-12 rounded border border-line object-contain">
                            <span class="flex-1">{{ $line->product->name }} <span class="text-muted">× {{ $line->quantity }}</span></span>
                            <span class="whitespace-nowrap">{{ $money::format($line->total) }}</span>
                        </li>
                    @endforeach
                </ul>
                @php($free = $subtotal >= $rules['free_over'])
                <dl class="space-y-2 border-t border-line pt-3 text-sm">
                    <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd>{{ $money::format($subtotal) }}</dd></div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Shipping</dt>
                        @if ($free)
                            <dd>Free</dd>
                        @else
                            <dd x-text="near.includes(region) ? @js($money::format($rules['near_fee'])) : @js($money::format($rules['fee']))">{{ $money::format($rules['fee']) }}</dd>
                        @endif
                    </div>
                    <div class="flex justify-between border-t border-line pt-2 text-base font-bold">
                        <dt>Total</dt>
                        @if ($free)
                            <dd>{{ $money::format($subtotal) }}</dd>
                        @else
                            <dd x-text="near.includes(region) ? @js($money::format($subtotal + $rules['near_fee'])) : @js($money::format($subtotal + $rules['fee']))">{{ $money::format($subtotal + $rules['fee']) }}</dd>
                        @endif
                    </div>
                </dl>
                <button class="btn-primary w-full py-3 text-base" :disabled="sending" @disabled(empty($methods))>
                    <span x-show="!sending">Place order</span>
                    <span x-cloak x-show="sending">Placing your order…</span>
                </button>
                <p class="text-xs text-muted">By placing your order you agree to our terms of sale and returns policy.</p>
            </aside>
        </form>
    </div>
</x-layouts.store>
