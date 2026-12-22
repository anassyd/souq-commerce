<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'brand', 'sku', 'description', 'price', 'compare_at_price',
        'stock', 'images', 'rating', 'review_count', 'is_featured', 'is_active', 'source_id',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'price' => 'integer',
            'compare_at_price' => 'integer',
            'stock' => 'integer',
            'rating' => 'float',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Admin can leave the slug empty: build a unique one from the name.
        static::saving(function (Product $product) {
            if (blank($product->slug)) {
                $base = Str::slug($product->name, language: 'ar') ?: 'product';
                $slug = $base;
                $i = 2;

                while (static::where('slug', $slug)->whereKeyNot($product->id)->exists()) {
                    $slug = $base.'-'.$i++;
                }

                $product->slug = $slug;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @return list<string> */
    public function imageUrls(): array
    {
        return collect($this->images ?? [])
            ->map(fn (string $path) => Str::startsWith($path, ['http://', 'https://']) ? $path : Storage::disk('public')->url($path))
            ->values()
            ->all();
    }

    public function imageUrl(): ?string
    {
        return $this->imageUrls()[0] ?? null;
    }

    public function discountPercent(): int
    {
        if (! $this->compare_at_price || $this->compare_at_price <= $this->price) {
            return 0;
        }

        return (int) round(100 - $this->price / $this->compare_at_price * 100);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function refreshRating(): void
    {
        $stats = $this->reviews()->where('is_approved', true)->selectRaw('avg(rating) as avg, count(*) as total')->first();

        $this->forceFill([
            'rating' => round((float) $stats->avg, 2),
            'review_count' => (int) $stats->total,
        ])->save();
    }
}
