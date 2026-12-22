<?php

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Models\Payment;
use App\Payments\Gateway;
use App\Payments\StartResult;
use Illuminate\Http\Request;

/** InstaPay, wallet or bank transfer: the admin marks the order paid once the money arrives. */
class ManualTransfer extends Gateway
{
    public function isAvailable(string $country): bool
    {
        return $this->supports($country) && (bool) ($this->method['enabled'] ?? false);
    }

    public function isOnline(): bool
    {
        return false;
    }

    public function start(Order $order, Payment $payment): StartResult
    {
        return StartResult::done(
            'Amount due: '.$order->money($order->total).'. '.$this->method['instructions'].' Your order number: '.$order->number
        );
    }

    public function verify(Payment $payment, Request $request): string
    {
        return $payment->status;
    }
}
