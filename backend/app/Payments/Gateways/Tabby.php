<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\PaymentException;
use App\Payments\StartResult;
use App\Support\Money;
use Illuminate\Http\Request;

/**
 * Tabby: split in 4, no interest. The payment is captured as soon as Tabby
 * authorises it. Docs: https://docs.tabby.ai
 */
class Tabby extends Gateway
{
    private function cfg(string $key): ?string
    {
        return config("payments.tabby.$key");
    }

    private function api()
    {
        return $this->http()->withToken($this->cfg('secret_key'));
    }

    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && $this->cfg('secret_key') && $this->cfg('merchant_code');
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        $return = $this->returnUrl($payment);

        $response = $this->api()->post($this->cfg('base_url').'/api/v2/checkout', [
            'payment' => [
                'amount' => Money::decimal($payment->amount),
                'currency' => $payment->currency,
                'description' => 'Order '.$order->number,
                'buyer' => [
                    'name' => $order->customer_name,
                    'email' => $this->email($order),
                    'phone' => $this->internationalPhone($order->customer_phone, $order->country),
                ],
                'shipping_address' => ['city' => $order->city, 'address' => $order->address, 'zip' => '00000'],
                'order' => [
                    'reference_id' => $order->number,
                    'shipping_amount' => Money::decimal($order->shipping),
                    'tax_amount' => '0.00',
                    'items' => $order->items->map(fn ($item) => [
                        'title' => $item->name,
                        'quantity' => $item->quantity,
                        'unit_price' => Money::decimal($item->unit_price),
                        'category' => 'General',
                    ])->all(),
                ],
                'buyer_history' => [
                    'registered_since' => ($order->user?->created_at ?? now())->toIso8601String(),
                    'loyalty_level' => $order->user ? $order->user->orders()->where('payment_status', 'paid')->count() : 0,
                ],
                'order_history' => [],
            ],
            'lang' => 'ar',
            'merchant_code' => $this->cfg('merchant_code'),
            'merchant_urls' => ['success' => $return, 'cancel' => $return, 'failure' => $return],
        ]);

        if (! $response->successful()) {
            $this->fail('checkout failed', $response);
        }

        $url = $response->json('configuration.available_products.installments.0.web_url');

        if ($response->json('status') === 'rejected' || ! $url) {
            throw new PaymentException('Tabby is not available for this order. Choose another payment method.');
        }

        $payment->update(['reference' => $response->json('payment.id')]);

        return StartResult::redirect($url);
    }

    public function verify(Payment $payment, Request $request): string
    {
        $base = $this->cfg('base_url').'/api/v2/payments/'.$payment->reference;
        $response = $this->api()->get($base);

        if (! $response->successful()) {
            return $payment->status;
        }

        if ((int) round($response->json('amount') * 100) !== $payment->amount) {
            return $payment->status;
        }

        $status = strtoupper((string) $response->json('status'));

        if ($status === 'AUTHORIZED') {
            $capture = $this->api()->post($base.'/captures', ['amount' => Money::decimal($payment->amount)]);
            $status = $capture->successful() ? 'CLOSED' : $status;
        }

        return match ($status) {
            'CLOSED' => Payment::PAID,
            'REJECTED', 'EXPIRED' => Payment::FAILED,
            default => Payment::PENDING,
        };
    }

    public function paymentFromWebhook(Request $request): ?Payment
    {
        return $this->findByReference($request->json('id'));
    }
}
