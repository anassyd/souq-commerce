<x-layouts.store title="My orders">
    <div class="container-store mt-8 max-w-4xl">
        <h1 class="text-3xl font-bold">My orders</h1>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-line p-12 text-center">
                <p class="text-lg font-semibold">You have no orders yet</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-4">Start shopping</a>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-3xl bg-cream">
                <table class="w-full text-sm">
                    <thead class="border-b border-line bg-paper text-muted">
                        <tr>
                            <th class="p-3 text-start font-medium">Order</th>
                            <th class="p-3 text-start font-medium">Date</th>
                            <th class="p-3 text-start font-medium">Items</th>
                            <th class="p-3 text-start font-medium">Total</th>
                            <th class="p-3 text-start font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="p-3"><a href="{{ route('orders.show', $order) }}" class="font-semibold text-brand hover:underline">{{ $order->number }}</a></td>
                                <td class="p-3">{{ $order->created_at->translatedFormat('j F Y') }}</td>
                                <td class="p-3">{{ $order->items_count }}</td>
                                <td class="p-3">{{ $order->money($order->total) }}</td>
                                <td class="p-3">{{ $order->status->getLabel() }} · <span class="text-muted">{{ $order->payment_status->getLabel() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-layouts.store>
