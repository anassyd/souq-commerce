<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('store:import-demo {--fresh : Delete existing demo products first}')]
#[Description('Import the demo furniture catalogue (Arabic names, SAR prices) with the cut-out images in database/data/images/cut')]
class ImportDemoCatalog extends Command
{
    public function handle(): int
    {
        $catalog = require database_path('data/catalog.php');
        $disk = Storage::disk('public');

        if ($this->option('fresh')) {
            Product::whereNotNull('source_id')->each(function (Product $product) use ($disk) {
                $disk->deleteDirectory("products/{$product->slug}");
                $product->delete();
            });
            $this->line('Old demo products removed.');
        }

        // Menu order follows the catalogue. (An arrow fn would copy $sort, so loop.)
        $categories = collect();
        foreach (array_keys($catalog['categories']) as $sort => $slug) {
            $categories[$slug] = Category::updateOrCreate(['slug' => $slug], ['name' => $catalog['categories'][$slug], 'sort' => $sort]);
        }

        $imported = $missing = [];

        foreach ($catalog['products'] as $slug => [$categorySlug, $name, $description, $price, $compareAt, $stock, $size]) {
            $source = $this->cutout($slug);

            if (! $source) {
                $missing[] = $slug;

                continue;
            }

            $path = "products/$slug/1.webp";
            $disk->put($path, file_get_contents($source));

            [$w, $d, $h] = $size;

            Product::updateOrCreate(['source_id' => $slug], [
                'category_id' => $categories[$categorySlug]->id,
                'name' => $name,
                'slug' => $slug,
                'brand' => null,
                'sku' => 'SQ-'.strtoupper($slug),
                'description' => $description."\n\nSize: W $w × D $d × H $h cm",
                'price' => $price * 100,
                'compare_at_price' => $compareAt ? $compareAt * 100 : null,
                'stock' => $stock,
                'images' => [$path],
                'is_featured' => $compareAt === null && $price >= 1000,
                'is_active' => true,
            ]);

            $imported[$categorySlug] ??= $path;
        }

        // A category shows only once it has a product, with that product's image.
        foreach ($categories as $slug => $category) {
            $category->update(['is_active' => isset($imported[$slug]), 'image' => $imported[$slug] ?? null]);
        }

        if ($hero = $this->cutout($catalog['hero'] ?? '')) {
            $disk->put('hero/hero.webp', file_get_contents($hero));
            $this->line('Hero image updated.');
        }

        cache()->forget('nav-categories');

        $this->info(Product::whereNotNull('source_id')->count().' demo products in '.count($imported).' categories.');

        if ($missing) {
            $this->warn(count($missing).' products are waiting for their image: '.implode(', ', $missing));
        }

        return self::SUCCESS;
    }

    private function cutout(string $slug): ?string
    {
        $path = database_path("data/images/cut/$slug.webp");

        return $slug !== '' && is_file($path) ? $path : null;
    }
}
