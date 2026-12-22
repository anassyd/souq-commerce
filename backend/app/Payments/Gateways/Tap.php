<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\StartResult;
use Illuminate\Http\Request;

/**
 * Tap Payments hosted page (src_all shows every method enabled on the
 * account: cards, mada, Apple Pay, STC Pay, ...). One account per country.
 * Docs: https://developers.tap.company
 */
class Tap extends Gateway
{
    private const API = 'https://api.tap.company/v2';

    private function key(string $country): ?string
    {
        return config("payments.tap.$country.secret_key");
    }

    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && $this->key($country);
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        [$first, $last] = $this->splitName($order->customer_name);

        $response = $this->http()->withToken($this->key($order->country))->post(self::API.'/charges', [
            'amount' => round($payment->amount / 100, 2),
            'currency' => $payment->currency,
            'customer_initiated' => true,
            'threeDSecure' => true,
            'description' => 'Order '.$order->number,
            'reference' => ['transaction' => (string) $payment->id, 'order' => $order->number],
            'customer' => [
                'first_name' => $first,
                'last_name' => $last,
                'email' => $this->email($order),
                'phone' => [
                    'country_code' => ltrim(config("store.countries.{$order->country}.phone_prefix"), '+'),
                    'number' => $this->localPhone($order->customer_phone, $order->country),
                ],
            ],
            'source' => ['id' => 'src_all'],
            'post' => ['url' => $this->webhookUrl()],
            'redirect' => ['url' => $this->returnUrl($payment)],
            'metadata' => ['payment' => (string) $payment->id],
        ]);

        if (! $response->successful() || ! $response->json('transaction.url')) {
            $this->fail('charge failed', $response);
        }

        $payment->update(['reference' => $response->json('id')]);

        return StartResult::redirect($response->json('transaction.url'));
    }

    public function verify(Payment $payment, Request $request): string
    {
        $response = $this->http()->withToken($this->key($payment->order->country))->get(self::API.'/charges/'.$payment->reference);

        if (! $response->successful()) {
            return $payment->status;
        }

        if ((int) round($response->json('amount') * 100) !== $payment->amount || $response->json('currency') !== $payment->currency) {
            return $payment->status;
        }

        return match (strtoupper((string) $response->json('status'))) {
            'CAPTURED' => Payment::PAID,
            'INITIATED', 'IN_PROGRESS', 'AUTHORIZED' => Payment::PENDING,
            default => Payment::FAILED,
        };
    }

    public function paymentFromWebhook(Request $request): ?Payment
    {
        return $this->findByReference($request->json('id'));
    }
}
