<?php

namespace App\Payments;

final class StartResult
{
    private function __construct(
        public readonly ?string $redirectUrl,
        public readonly ?string $message,
        public readonly ?string $reference,
    ) {}

    /** Send the customer to the gateway's payment page. */
    public static function redirect(string $url): self
    {
        return new self($url, null, null);
    }

    /** Nothing to pay online now (cash on delivery, bank transfer...). */
    public static function done(string $message, ?string $reference = null): self
    {
        return new self(null, $message, $reference);
    }
}
