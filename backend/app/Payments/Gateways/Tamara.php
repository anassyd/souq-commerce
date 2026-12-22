<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\StartResult;
use Illuminate\Http\Request;

/**
 * Tamara: split in 3, no interest. The order is authorised when the customer
 * comes back approved. Capture it from the Tamara dashboard when you ship
 * (or turn on auto-capture in your Tamara account).
 * Docs: https://docs.tamara.co
 */
class Tamara extends Gateway
{
    private function cfg(string $key): ?string
    {
        return config("payments.tamara.$key");
    }

    private function api()
    {
        return $this->http()->withToken($this->cfg('token'));
    }

    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && $this->cfg('token');
    }

    private function money(int $amount, string $currency): array
    {
        return ['amount' => round($amount / 100, 2), 'currency' => $currency];
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        [$first, $last] = $this->splitName($order->customer_name);
        $phone = $this->internationalPhone($order->customer_phone, $order->country);
        $return = $this->returnUrl($payment);
        $cur = $payment->currency;

        $response = $this->api()->post($this->cfg('base_url').'/checkout', [
            'order_reference_id' => $order->number.'-'.$payment->id,
            'order_number' => $order->number,
            'total_amount' => $this->money($payment->amount, $cur),
            'description' => 'Order '.$order->number,
            'country_code' => $order->country,
            'payment_type' => 'PAY_BY_INSTALMENTS',
            'instalments' => 3,
            'locale' => 'ar_SA',
            'items' => $order->items->map(fn ($item) => [
                'reference_id' => (string) $item->id,
                'type' => 'Physical',
                'name' => $item->name,
                'sku' => (string) ($item->product_id ?? $item->id),
                'quantity' => $item->quantity,
                'unit_price' => $this->money($item->unit_price, $cur),
                'total_amount' => $this->money($item->total, $cur),
            ])->all(),
            'consumer' => ['first_name' => $first, 'last_name' => $last, 'phone_number' => $phone, 'email' => $this->email($order)],
            'shipping_address' => [
                'first_name' => $first, 'last_name' => $last, 'line1' => $order->address,
                'city' => $order->city, 'region' => $order->region, 'country_code' => $order->country, 'phone_number' => $phone,
            ],
            'tax_amount' => $this->money(0, $cur),
            'shipping_amount' => $this->money($order->shipping, $cur),
            'merchant_url' => ['success' => $return, 'failure' => $return, 'cancel' => $return, 'notification' => $this->webhookUrl()],
        ]);

        if (! $response->successful() || ! $response->json('checkout_url')) {
            $this->fail('checkout failed', $response);
        }

        $payment->update(['reference' => $response->json('order_id')]);

        return StartResult::redirect($response->json('checkout_url'));
    }

    public function verify(Payment $payment, Request $request): string
    {
        $base = $this->cfg('base_url').'/orders/'.$payment->reference;
        $response = $this->api()->get($base);

        if (! $response->successful()) {
            return $payment->status;
        }

        if ((int) round($response->json('total_amount.amount') * 100) !== $payment->amount) {
            return $payment->status;
        }

        $status = (string) $response->json('status');

        if ($status === 'approved') {
            $authorise = $this->api()->post($base.'/authorise');
            $status = $authorise->successful() ? (string) $authorise->json('status', 'authorised') : $status;
        }

        return match ($status) {
            'authorised', 'fully_captured', 'partially_captured' => Payment::PAID,
            'declined', 'expired', 'canceled', 'cancelled' => Payment::FAILED,
            default => Payment::PENDING,
        };
    }

    public function paymentFromWebhook(Request $request): ?Payment
    {
        return $this->findByReference($request->json('order_id'));
    }
}
