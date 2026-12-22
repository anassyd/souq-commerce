<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        return view('store.wishlist', [
            'products' => auth()->user()->wishlist()->active()->with('category')->latest('wishlist_items.created_at')->get(),
        ]);
    }

    public function toggle(Product $product): RedirectResponse
    {
        $result = auth()->user()->wishlist()->toggle($product->id);

        return back()->with('success', $result['attached'] ? 'Added to your wishlist.' : 'Removed from your wishlist.');
    }
}
