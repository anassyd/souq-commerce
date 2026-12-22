<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Payments\Gateway;
use App\Support\Cart;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    /**
     * Create the order from the session cart: prices come from the database,
     * stock is checked and reserved inside one transaction.
     *
     * @param  array{customer_name: string, customer_phone: string, customer_email: ?string, region: string, city: string, address: string, notes: ?string}  $customer
     */
    public function handle(array $customer, Gateway $gateway, ?int $userId, string $country): array
    {
        return DB::transaction(function () use ($customer, $gateway, $userId, $country) {
            $raw = Cart::raw();
            $products = Product::active()->whereIn('id', array_keys($raw))->lockForUpdate()->get()->keyBy('id');

            if ($products->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $lines = [];
            foreach ($raw as $id => $qty) {
                $product = $products->get($id);

                if (! $product) {
                    continue;
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => $product->stock > 0
                            ? "Only {$product->stock} of “{$product->name}” left. Update the quantity in your cart."
                            : "“{$product->name}” is out of stock. Remove it from your cart to continue.",
                    ]);
                }

                $unit = Money::convert($product->price, $country);
                $lines[] = compact('product', 'qty', 'unit');
            }

            $subtotal = array_sum(array_map(fn ($l) => $l['unit'] * $l['qty'], $lines));
            $shipping = Cart::shipping($subtotal, $customer['region'], $country);

            $order = Order::create([
                ...$customer,
                'number' => Order::generateNumber(),
                'user_id' => $userId,
                'status' => OrderStatus::Pending,
                'payment_status' => $gateway->isOnline() ? PaymentStatus::Pending : PaymentStatus::Unpaid,
                'payment_method' => $gateway->key,
                'country' => $country,
                'currency' => Money::currency($country),
                'exchange_rate' => Money::config($country)['rate'],
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            foreach ($lines as $l) {
                $order->items()->create([
                    'product_id' => $l['product']->id,
                    'name' => $l['product']->name,
                    'image' => $l['product']->images[0] ?? null,
                    'unit_price' => $l['unit'],
                    'quantity' => $l['qty'],
                    'total' => $l['unit'] * $l['qty'],
                ]);
                $l['product']->decrement('stock', $l['qty']);
            }

            $payment = $order->payments()->create([
                'gateway' => $gateway->key,
                'amount' => $order->total,
                'currency' => $order->currency,
                'status' => $gateway->isOnline() ? Payment::INITIATED : Payment::PENDING,
            ]);

            return [$order->load('items'), $payment];
        });
    }
}
