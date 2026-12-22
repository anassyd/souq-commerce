<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Payments\PaymentManager;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function home(PaymentManager $payments): View
    {
        $cards = fn ($q) => $q->active()->with('category')->where('stock', '>', 0);

        $deals = $cards(Product::query())->whereNotNull('compare_at_price')
            ->orderByRaw('(compare_at_price - price) / compare_at_price desc')->take(9)->get();

        // The hero shows a styled set if one was uploaded, otherwise a plain modern sofa (the ornate ones clash with the theme).
        $heroImage = collect(['hero/hero.webp', 'hero/hero.png', 'hero/hero.jpg'])
            ->first(fn ($path) => Storage::disk('public')->exists($path));
        $heroProduct = $cards(Product::query())
            ->whereHas('category', fn ($query) => $query->where('slug', 'sofas'))
            ->orderByRaw("source_id in ('sofa_02', 'Sofa_01') desc")->orderByDesc('price')->first();

        $methods = $payments->available(Money::country());

        return view('store.home', [
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->active()])->get(),
            'heroImage' => $heroImage ? Storage::disk('public')->url($heroImage) : ($heroProduct?->imageUrls()[1] ?? $heroProduct?->imageUrl()),
            'heroProduct' => $heroProduct,
            'pendant' => Product::active()->whereIn('source_id', ['concrete-pendant-trio', 'rattan-pendant-light', 'modern_ceiling_lamp_01'])->first(),
            'dealOfTheDay' => $deals->first(),
            'deals' => $deals->skip(1)->values(),
            'featured' => $cards(Product::query())->orderByDesc('is_featured')->orderByDesc('price')->take(8)->get(),
            'newest' => $cards(Product::query())->latest('id')->take(8)->get(),
            'installments' => collect(['tabby', 'tamara'])->filter(fn ($key) => isset($methods[$key]))->isNotEmpty(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', Rule::in(['newest', 'price-asc', 'price-desc', 'rating', 'discount'])],
        ]);

        $category = isset($filters['category']) ? Category::active()->where('slug', $filters['category'])->first() : null;

        $products = Product::active()->with('category')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$term}%")
                ->orWhere('brand', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")))
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            // Filters are typed in the shopper's currency; prices are stored in the base currency.
            ->when($filters['min'] ?? null, fn ($q, $min) => $q->where('price', '>=', $this->toEgp($min)))
            ->when($filters['max'] ?? null, fn ($q, $max) => $q->where('price', '<=', $this->toEgp($max)))
            ->when($filters['sort'] ?? 'newest', fn ($q, $sort) => match ($sort) {
                'price-asc' => $q->orderBy('price'),
                'price-desc' => $q->orderByDesc('price'),
                'rating' => $q->orderByDesc('rating')->orderByDesc('review_count'),
                'discount' => $q->whereNotNull('compare_at_price')->orderByRaw('(compare_at_price - price) / compare_at_price desc'),
                default => $q->latest('id'),
            })
            ->paginate(24)
            ->withQueryString();

        return view('store.products', [
            'products' => $products,
            'categories' => Category::active()->get(),
            'category' => $category,
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'reviews' => fn ($q) => $q->where('is_approved', true)->latest()]);

        return view('store.product', [
            'product' => $product,
            'related' => Product::active()->with('category')
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->inRandomOrder()->take(4)->get(),
            'myReview' => auth()->check() ? $product->reviews->firstWhere('user_id', auth()->id()) : null,
            'inWishlist' => auth()->check() && auth()->user()->wishlist()->whereKey($product->id)->exists(),
        ]);
    }

    public function country(Request $request): RedirectResponse
    {
        $data = $request->validate(['country' => ['required', Rule::in(array_keys(config('store.countries')))]]);
        session(['country' => $data['country']]);

        return back();
    }

    private function toEgp(float $amount): int
    {
        $rate = \App\Support\Money::config()['rate'];

        return (int) round($amount * 100 / $rate);
    }
}
