<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\StartResult;
use Illuminate\Http\Request;

/**
 * Moyasar hosted invoice page: mada, Visa / Mastercard, Apple Pay, STC Pay.
 * Docs: https://docs.moyasar.com
 */
class Moyasar extends Gateway
{
    private const API = 'https://api.moyasar.com/v1';

    private function key(): ?string
    {
        return config('payments.moyasar.secret_key');
    }

    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && $this->key();
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        $response = $this->http()->withBasicAuth($this->key(), '')->post(self::API.'/invoices', [
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'description' => 'Order '.$order->number,
            'callback_url' => $this->webhookUrl(),
            'success_url' => $this->returnUrl($payment),
            'back_url' => route('cart.index'),
            'metadata' => ['order' => $order->number, 'payment' => (string) $payment->id],
        ]);

        if (! $response->successful() || ! $response->json('url')) {
            $this->fail('invoice failed', $response);
        }

        $payment->update(['reference' => $response->json('id')]);

        return StartResult::redirect($response->json('url'));
    }

    public function verify(Payment $payment, Request $request): string
    {
        $response = $this->http()->withBasicAuth($this->key(), '')->get(self::API.'/invoices/'.$payment->reference);

        if (! $response->successful()) {
            return $payment->status;
        }

        if ((int) $response->json('amount') !== $payment->amount || $response->json('currency') !== $payment->currency) {
            return $payment->status;
        }

        return match ($response->json('status')) {
            'paid' => Payment::PAID,
            'expired', 'canceled', 'failed' => Payment::FAILED,
            default => Payment::PENDING,
        };
    }

    public function paymentFromWebhook(Request $request): ?Payment
    {
        return $this->findByReference($request->input('data.invoice_id') ?? $request->input('invoice_id') ?? $request->input('id'));
    }
}
