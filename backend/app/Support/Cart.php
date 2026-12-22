<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session cart: ['product_id' => quantity]. Prices are always read from the
 * database, never from the session, and converted to the shopper's currency.
 */
class Cart
{
    private const KEY = 'cart';

    public const MAX_QTY = 10;

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(Product $product, int $quantity = 1): void
    {
        $cart = self::raw();
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $quantity, self::MAX_QTY, $product->stock);
        session([self::KEY => $cart]);
    }

    public static function set(int $productId, int $quantity): void
    {
        $cart = self::raw();

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min($quantity, self::MAX_QTY);
        }

        session([self::KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /**
     * Lines with live product data. Products that are gone or inactive are
     * dropped and quantities are capped at the current stock.
     *
     * @return Collection<int, object{product: Product, quantity: int, unit: int, total: int}>
     */
    public static function lines(?string $country = null): Collection
    {
        $raw = self::raw();

        if (! $raw) {
            return collect();
        }

        $products = Product::active()->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(function ($qty, $id) use ($products, $country) {
                $product = $products[$id];
                $quantity = max(0, min($qty, $product->stock));
                $unit = Money::convert($product->price, $country);

                return (object) ['product' => $product, 'quantity' => $quantity, 'unit' => $unit, 'total' => $unit * $quantity];
            })
            ->filter(fn ($line) => $line->quantity > 0)
            ->values();
    }

    public static function subtotal(Collection $lines): int
    {
        return $lines->sum('total');
    }

    /** Shipping in the country's currency. Null region = not chosen yet (shows the standard fee). */
    public static function shipping(int $subtotal, ?string $region = null, ?string $country = null): int
    {
        $rules = Money::config($country)['shipping'];

        if ($subtotal === 0 || $subtotal >= $rules['free_over']) {
            return 0;
        }

        return in_array($region, $rules['near_regions'], true) ? $rules['near_fee'] : $rules['fee'];
    }
}
