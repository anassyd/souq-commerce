<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\StartResult;
use Illuminate\Http\Request;

/**
 * PayTabs hosted payment page. Profiles are per region (Egypt / Saudi),
 * each with its own base URL, profile id and server key.
 * Docs: https://site.paytabs.com/en/pt2-documentation/
 */
class PayTabs extends Gateway
{
    private function cfg(string $country, string $key): mixed
    {
        return config("payments.paytabs.$country.$key");
    }

    private function api(string $country)
    {
        return $this->http()->withHeaders(['authorization' => $this->cfg($country, 'server_key')]);
    }

    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && $this->cfg($country, 'profile_id') && $this->cfg($country, 'server_key');
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        $c = $order->country;

        $response = $this->api($c)->post($this->cfg($c, 'base_url').'/payment/request', [
            'profile_id' => (int) $this->cfg($c, 'profile_id'),
            'tran_type' => 'sale',
            'tran_class' => 'ecom',
            'cart_id' => $order->number.'-'.$payment->id,
            'cart_currency' => $payment->currency,
            'cart_amount' => round($payment->amount / 100, 2),
            'cart_description' => 'Order '.$order->number,
            'paypage_lang' => 'ar',
            'hide_shipping' => true,
            'customer_details' => [
                'name' => $order->customer_name,
                'email' => $this->email($order),
                'phone' => $this->internationalPhone($order->customer_phone, $c),
                'street1' => $order->address,
                'city' => $order->city,
                'state' => $order->region,
                'country' => $c,
                'zip' => '00000',
            ],
            'callback' => $this->webhookUrl(),
            'return' => $this->returnUrl($payment),
        ]);

        if (! $response->successful() || ! $response->json('redirect_url')) {
            $this->fail('payment request failed', $response);
        }

        $payment->update(['reference' => $response->json('tran_ref')]);

        return StartResult::redirect($response->json('redirect_url'));
    }

    public function verify(Payment $payment, Request $request): string
    {
        $c = $payment->order->country;

        $response = $this->api($c)->post($this->cfg($c, 'base_url').'/payment/query', [
            'profile_id' => (int) $this->cfg($c, 'profile_id'),
            'tran_ref' => $payment->reference,
        ]);

        if (! $response->successful()) {
            return $payment->status;
        }

        if ((int) round($response->json('cart_amount') * 100) !== $payment->amount || $response->json('cart_currency') !== $payment->currency) {
            return $payment->status;
        }

        return match ($response->json('payment_result.response_status')) {
            'A' => Payment::PAID,
            'H', 'P' => Payment::PENDING,
            default => Payment::FAILED,
        };
    }

    public function paymentFromWebhook(Request $request): ?Payment
    {
        return $this->findByReference($request->input('tran_ref') ?? $request->input('tranRef'));
    }
}
