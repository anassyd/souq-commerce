<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $lines = Cart::lines();
        $subtotal = Cart::subtotal($lines);

        return view('store.cart', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => Cart::shipping($subtotal),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:'.Cart::MAX_QTY]]);
        $qty = (int) ($validated['quantity'] ?? 1);

        if (! $product->inStock()) {
            return back()->with('error', 'This item is out of stock.');
        }

        Cart::add($product, max(1, $qty));

        return back()->with('cart_added', $product->name);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $qty = (int) $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_QTY]])['quantity'];
        Cart::set($product->id, $qty);

        return back();
    }

    public function remove(Product $product): RedirectResponse
    {
        Cart::set($product->id, 0);

        return back()->with('success', 'Removed from your cart.');
    }
}
