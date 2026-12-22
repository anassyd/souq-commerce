<?php

namespace App\Payments;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentManager
{
    public function gateway(string $key): Gateway
    {
        $method = config("payments.methods.$key");

        if (! $method) {
            throw new InvalidArgumentException("Unknown payment method [$key].");
        }

        return new $method['driver']($key, $method);
    }

    /** @return array<string, Gateway> methods offered at checkout for a country */
    public function available(string $country): array
    {
        return collect(array_keys(config('payments.methods')))
            ->mapWithKeys(fn ($key) => [$key => $this->gateway($key)])
            ->filter(fn (Gateway $gateway) => $gateway->isAvailable($country))
            ->all();
    }

    /** @return array<string, array{gateway: Gateway, countries: list<string>, available: array<string, bool>}> for the admin overview */
    public function overview(): array
    {
        return collect(config('payments.methods'))
            ->map(fn ($method, $key) => [
                'gateway' => $gateway = $this->gateway($key),
                'countries' => $method['countries'],
                'available' => collect(array_keys(config('store.countries')))
                    ->mapWithKeys(fn ($country) => [$country => $gateway->isAvailable($country)])->all(),
            ])
            ->all();
    }

    /**
     * Record a verified status on the payment and its order. Safe to call
     * twice (return URL and webhook can both arrive): a final status is kept.
     */
    public function apply(Payment $payment, string $status): void
    {
        DB::transaction(function () use ($payment, $status) {
            $payment = Payment::lockForUpdate()->find($payment->id);

            if ($payment->isFinal() || $payment->status === $status) {
                return;
            }

            $payment->update(['status' => $status]);
            $order = $payment->order;

            match ($status) {
                Payment::PAID => $order->update([
                    'payment_status' => PaymentStatus::Paid,
                    'paid_at' => now(),
                    'status' => $order->status === OrderStatus::Pending ? OrderStatus::Processing : $order->status,
                ]),
                Payment::FAILED => $order->update(['payment_status' => PaymentStatus::Failed]),
                default => $order->update(['payment_status' => PaymentStatus::Pending]),
            };

            if ($status === Payment::FAILED) {
                $order->cancel();
            }
        });
    }
}
