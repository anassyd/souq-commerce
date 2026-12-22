<?php

namespace App\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Base class for a payment method.
 *
 * Flow: start() is called right after the order is created. Online gateways
 * return a redirect to the gateway's page; when the customer comes back
 * (return URL) or the gateway calls us (webhook), verify() asks the gateway's
 * API for the real status. A browser redirect alone never marks an order paid.
 */
abstract class Gateway
{
    public function __construct(public readonly string $key, protected readonly array $method) {}

    /** Keys present and method enabled for this country. */
    abstract public function isAvailable(string $country): bool;

    abstract public function start(Order $order, Payment $payment): StartResult;

    /** Ask the gateway for the payment's real status: Payment::PAID, PENDING or FAILED. */
    abstract public function verify(Payment $payment, Request $request): string;

    /** Find which payment a webhook call is about, or null if it isn't ours. */
    public function paymentFromWebhook(Request $request): ?Payment
    {
        return null;
    }

    public function label(): string
    {
        return $this->method['label'];
    }

    public function hint(): ?string
    {
        return $this->method['hint'] ?? null;
    }

    public function isOnline(): bool
    {
        return true;
    }

    protected function supports(string $country): bool
    {
        return in_array($country, $this->method['countries'], true);
    }

    protected function returnUrl(Payment $payment): string
    {
        return route('payments.return', $payment);
    }

    protected function webhookUrl(): string
    {
        return route('payments.webhook', $this->key);
    }

    protected function http(): PendingRequest
    {
        return Http::acceptJson()->asJson()->timeout(30)->connectTimeout(10);
    }

    /** Throw a customer-facing error and log the gateway's answer. */
    protected function fail(string $context, ?Response $response = null): never
    {
        Log::warning("Payment gateway [{$this->key}] {$context}", [
            'status' => $response?->status(),
            'body' => $response?->json() ?? $response?->body(),
        ]);

        throw new PaymentException('Could not start the payment with '.$this->label().'. Try another payment method or try again later.');
    }

    protected function findByReference(?string $reference): ?Payment
    {
        if (! $reference) {
            return null;
        }

        return Payment::where('reference', (string) $reference)
            ->whereIn('gateway', array_keys(array_filter(config('payments.methods'), fn ($m) => $m['driver'] === static::class)))
            ->latest('id')
            ->first();
    }

    /** [first, last] name for gateways that want them split. */
    protected function splitName(string $name): array
    {
        $parts = preg_split('/\s+/u', trim($name), 2);

        return [$parts[0] ?: 'Customer', $parts[1] ?? $parts[0] ?: 'Customer'];
    }

    /** Phone without the country prefix or leading zero, e.g. 501234567 / 1001234567. */
    protected function localPhone(string $phone, string $country): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        $code = ltrim(config("store.countries.$country.phone_prefix"), '+');

        if (str_starts_with($digits, '00'.$code)) {
            $digits = substr($digits, strlen($code) + 2);
        } elseif (str_starts_with($digits, $code) && strlen($digits) > 10) {
            $digits = substr($digits, strlen($code));
        }

        return ltrim($digits, '0');
    }

    protected function internationalPhone(string $phone, string $country): string
    {
        return config("store.countries.$country.phone_prefix").$this->localPhone($phone, $country);
    }

    protected function email(Order $order): string
    {
        return $order->customer_email ?: 'orders+'.$order->number.'@'.parse_url(config('app.url'), PHP_URL_HOST);
    }
}
