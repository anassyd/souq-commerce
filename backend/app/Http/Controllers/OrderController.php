<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Signed link (guests) or the owner's account. */
    public function show(Request $request, Order $order): View
    {
        $owner = auth()->check() && $order->user_id === auth()->id();
        abort_unless($owner || $request->hasValidSignature() || auth()->user()?->isAdmin(), 403);

        return view('store.order', ['order' => $order->load('items')]);
    }

    public function index(): View
    {
        return view('store.account-orders', [
            'orders' => auth()->user()->orders()->withCount('items')->latest()->paginate(10),
        ]);
    }
}
