<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\StartResult;
use Illuminate\Http\Request;

class CashOnDelivery extends Gateway
{
    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && (bool) ($this->method['enabled'] ?? true);
    }

    public function isOnline(): bool
    {
        return false;
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        return StartResult::done('You will pay '.$order->money($order->total).' in cash to the courier on delivery.');
    }

    public function verify(Payment $payment, Request $request): string
    {
        return $payment->status;
    }
}
