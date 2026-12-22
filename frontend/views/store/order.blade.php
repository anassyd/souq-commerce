<x-layouts.store :title="'Order '.$order->number">
    <div class="container-store mt-8 max-w-3xl">
        @if (session('payment_message'))
            <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                <p class="text-lg font-semibold text-emerald-900">Thank you! Your order is placed.</p>
                <p class="mt-1 text-emerald-900">{{ session('payment_message') }}</p>
            </div>
        @endif

        <div class="mt-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold">Order {{ $order->number }}</h1>
                <p class="mt-1 text-sm text-muted">{{ $order->created_at->format('j F Y, g:i a') }}</p>
            </div>
            <div class="flex gap-2 text-sm">
                <span class="rounded-full bg-cream px-4 py-2">{{ $order->status->getLabel() }}</span>
                <span class="rounded-full bg-cream px-4 py-2">{{ $order->payment_status->getLabel() }}</span>
            </div>
        </div>

        @if ($order->payment_reference && $order->payment_status->value !== 'paid')
            <p class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                Payment reference: <strong class="text-xl">{{ $order->payment_reference }}</strong>
            </p>
        @endif

        <section class="mt-6 rounded-3xl bg-cream">
            <ul class="divide-y divide-line">
                @foreach ($order->items as $item)
                    <li class="flex items-center gap-4 p-4">
                        @if ($item->image)
                            <img src="{{ \Illuminate\Support\Str::startsWith($item->image, 'http') ? $item->image : \Illuminate\Support\Facades\Storage::disk('public')->url($item->image) }}" alt="" class="h-16 w-16 rounded border border-line object-contain">
                        @endif
                        <span class="flex-1">{{ $item->name }} <span class="text-muted">× {{ $item->quantity }}</span></span>
                        <span>{{ $order->money($item->total) }}</span>
                    </li>
                @endforeach
            </ul>
            <dl class="space-y-2 border-t border-line p-4 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd>{{ $order->money($order->subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Shipping</dt><dd>{{ $order->shipping ? $order->money($order->shipping) : 'Free' }}</dd></div>
                <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd>{{ $order->money($order->total) }}</dd></div>
            </dl>
        </section>

        <section class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-3xl bg-cream p-4 text-sm">
                <h2 class="font-semibold">Delivering to</h2>
                <p class="mt-2">{{ $order->customer_name }}</p>
                <p>{{ $order->customer_phone }}</p>
                <p class="mt-1 text-muted">{{ $order->address }}, {{ $order->city }}, {{ $order->region }}</p>
            </div>
            <div class="rounded-3xl bg-cream p-4 text-sm">
                <h2 class="font-semibold">Payment method</h2>
                <p class="mt-2">{{ $order->paymentLabel() }}</p>
            </div>
        </section>

        <p class="mt-6 text-sm text-muted">Keep this link to follow your order. If you have a question, send us your order number.</p>
        <a href="{{ route('products.index') }}" class="btn-outline mt-4">Continue shopping</a>
    </div>
</x-layouts.store>
