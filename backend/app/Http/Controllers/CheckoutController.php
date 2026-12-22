<?php

namespace App\Http\Controllers;

use App\Payments\PaymentException;
use App\Payments\PaymentManager;
use App\Services\PlaceOrder;
use App\Support\Cart;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(PaymentManager $payments): View|RedirectResponse
    {
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = Cart::subtotal($lines);
        $country = Money::country();

        return view('store.checkout', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => Cart::shipping($subtotal),
            'country' => Money::config(),
            'methods' => $payments->available($country),
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request, PaymentManager $payments, PlaceOrder $placeOrder): RedirectResponse
    {
        $country = Money::country();
        $cfg = Money::config($country);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'region' => ['required', Rule::in($cfg['regions'])],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(array_keys($payments->available($country)))],
        ], [
            'customer_phone.regex' => 'Enter a valid mobile number.',
            'payment_method.in' => 'Choose an available payment method.',
        ]);

        $gateway = $payments->gateway($data['payment_method']);
        unset($data['payment_method']);

        [$order, $payment] = $placeOrder->handle($data, $gateway, auth()->id(), $country);

        try {
            $result = $gateway->start($order, $payment);
        } catch (PaymentException $e) {
            // Nothing was charged: cancel the order (stock goes back) and keep the cart.
            $payment->update(['status' => 'failed']);
            $order->cancel();

            return redirect()->route('checkout.show')->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            $payment->update(['status' => 'failed']);
            $order->cancel();

            return redirect()->route('checkout.show')->withInput()->with('error', 'We could not reach the payment gateway. Try again or choose another payment method.');
        }

        // Online payments keep the cart until the gateway confirms, so a cancelled payment loses nothing.
        session(['pending_order' => $order->id]);

        if ($result->redirectUrl) {
            return redirect()->away($result->redirectUrl);
        }

        Cart::clear();

        if ($result->reference) {
            $order->update(['payment_reference' => $result->reference]);
        }

        return redirect()->to($order->publicUrl())->with('payment_message', $result->message);
    }
}
