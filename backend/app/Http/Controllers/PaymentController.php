<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Payments\PaymentManager;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /** The customer comes back from the gateway's page (GET or POST, depending on the gateway). */
    public function return(Request $request, Payment $payment, PaymentManager $payments): RedirectResponse
    {
        $gateway = $payments->gateway($payment->gateway);

        try {
            $payments->apply($payment, $gateway->verify($payment, $request));
        } catch (\Throwable $e) {
            report($e);
        }

        $payment->refresh();
        $order = $payment->order;

        if ($payment->status === Payment::PAID) {
            Cart::clear();

            return redirect()->to($order->publicUrl())->with('payment_message', 'Payment received. Thank you for your order!');
        }

        if ($payment->status === Payment::FAILED) {
            return redirect()->route('checkout.show')->with('error', 'The payment did not go through and the order was cancelled. Your items are still in your cart: try again or choose another payment method.');
        }

        // Still pending (e.g. kiosk reference, or the gateway hasn't confirmed yet).
        Cart::clear();

        return redirect()->to($order->publicUrl())->with('payment_message', $order->payment_reference
            ? 'Your order is placed. Pay using this reference: '.$order->payment_reference
            : 'Your order is placed and we are waiting for the gateway to confirm the payment. This page shows the latest status.');
    }

    /** Server-to-server notification from the gateway. Always answers 200 so it stops retrying. */
    public function webhook(Request $request, string $gateway, PaymentManager $payments): Response
    {
        abort_unless(config("payments.methods.$gateway"), 404);

        try {
            $driver = $payments->gateway($gateway);
            $payment = $driver->paymentFromWebhook($request);

            if ($payment) {
                // Use the driver of the method the payment was made with (one gateway can back several methods).
                $payments->apply($payment, $payments->gateway($payment->gateway)->verify($payment, $request));
            } else {
                Log::info("Payment webhook [$gateway] for an unknown payment", ['body' => $request->all()]);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response('OK');
    }
}
