<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Support\Collection;

class ShowroomService
{
    public function __construct(private readonly ReviewService $reviews) {}

    /**
     * The owner-approved showroom filters (v1.4). Vintage Series remains
     * source evidence only and is intentionally not a top-level filter.
     *
     * @return array<int, array{slug: string, label: string, category: string|null}>
     */
    public static function filterDefinitions(): array
    {
        return [
            ['slug' => 'all', 'label' => 'All Collections', 'category' => null],
            ['slug' => 'discovery-set', 'label' => 'Discovery Series', 'category' => 'discovery-set'],
            ['slug' => 'cult-series', 'label' => 'Cult Series', 'category' => 'cult-series'],
            ['slug' => 'wild-series', 'label' => 'Wild Series', 'category' => 'wild-series'],
            ['slug' => 'signature-series', 'label' => 'Signature Series', 'category' => 'signature-series'],
        ];
    }

    public function isValidFilter(?string $slug): bool
    {
        return $slug !== null && collect(self::filterDefinitions())->contains('slug', $slug);
    }

    public function catalogue(): Collection
    {
        return Category::query()
            ->active()
            ->with([
                'products' => fn ($query) => $query
                    ->active()
                    ->where('show_on_home', true)
                    ->with(['variants', 'images', 'notes', 'approvedReviews'])
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->orderBy('sort_order')
            ->get();
    }

    public function collectionsCatalogue(): Collection
    {
        $seriesOrder = ['signature-series', 'wild-series', 'vintage-series', 'cult-series'];

        return Category::query()
            ->active()
            ->whereIn('slug', $seriesOrder)
            ->with([
                'products' => fn ($query) => $query
                    ->active()
                    ->with(['variants', 'images', 'notes', 'approvedReviews'])
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->get()
            ->sortBy(fn (Category $cat) => array_search($cat->slug, $seriesOrder, true))
            ->values();
    }

    /**
     * Build the single ordered shelf. Product count is data-driven; the
     * carousel renders a three-position window over this one sequence.
     *
     * @return array<string, mixed>
     */
    public function shelf(Collection $categories): array
    {
        $products = $categories
            ->flatMap(fn (Category $category) => $category->products)
            ->values();

        $payloads = $products
            ->map(fn (Product $product) => $this->productPayload($product))
            ->values()
            ->all();

        return [
            'products' => $payloads,
            'filters' => $this->filters($payloads),
            'count' => count($payloads),
            'active_index' => $this->initialActiveIndex(count($payloads)),
        ];
    }

    /**
     * The opening view puts a real bottle in the centre cell with a neighbour
     * on either side.
     */
    private function initialActiveIndex(int $count): int
    {
        if ($count <= 1) {
            return 0;
        }

        return intdiv($count, 2);
    }

    /**
     * @param  array<int, array<string, mixed>>  $products
     * @return array<int, array{slug: string, label: string, count: int}>
     */
    public function filters(array $products): array
    {
        return collect(self::filterDefinitions())
            ->map(function (array $filter) use ($products) {
                $count = $filter['category'] === null
                    ? count($products)
                    : collect($products)->where('collectionSlug', $filter['category'])->count();

                return [
                    'slug' => $filter['slug'],
                    'label' => $filter['label'],
                    'count' => $count,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function productPayloads(Collection $categories): array
    {
        return $categories
            ->flatMap(fn (Category $category) => $category->products)
            ->map(fn (Product $product) => $this->productPayload($product))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function productPayload(Product $product): array
    {
        $variants = $product->variants
            ->where('is_active', true)
            ->sortBy('sort_order')
            ->values();

        $variant = $variants->first(fn ($option) => $option->isPurchasable()) ?? $variants->first();
        $images = $product->images->sortBy('sort_order')->values();

        $gallery = $images->map(function ($image) {
            return [
                'full' => '/'.$image->path,
                'small' => '/'.str_replace('.webp', '-480.webp', $image->path),
                'alt' => $image->alt_text,
            ];
        })->values()->all();

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->name,
            'collection' => $product->category?->name,
            'collectionSlug' => $product->category?->slug,
            'tagline' => $product->tagline,
            'description' => $product->description,
            'audience' => $product->audience,
            'longevity' => $product->longevity,
            'bestFor' => $product->best_for ?? [],
            'notes' => $product->notes->pluck('name')->values()->all(),
            'price' => $variant?->price ?? 0,
            'priceFormatted' => $variant ? Money::format($variant->price, $variant->currency) : '',
            'variantId' => $variant?->id,
            'variantLabel' => $variant?->label,
            'sku' => $variant?->sku,
            'stockStatus' => $variant?->stock_status ?? 'unavailable',
            'maxQuantity' => $variant?->maxPurchasableQuantity() ?? 0,
            'variants' => $variants->map(fn ($option) => [
                'id' => $option->id,
                'label' => $option->label,
                'volumeMl' => $option->volume_ml,
                'price' => $option->price,
                'priceFormatted' => Money::format($option->price, $option->currency),
                'sku' => $option->sku,
                'stockStatus' => $option->stock_status,
                'maxQuantity' => $option->maxPurchasableQuantity(),
            ])->values()->all(),
            'image' => $gallery[0]['full'] ?? null,
            'imageSmall' => $gallery[0]['small'] ?? null,
            'imageAlt' => $gallery[0]['alt'] ?? $product->name,
            'imageBaseRatio' => (float) config('ruwah.product_image_base_ratios.'.$product->slug, config('ruwah.product_image_base_ratios.default')),
            'gallery' => $gallery,
            'reviews' => $this->reviews->summaryFor($product),
            'reviewsUrl' => '/product/'.$product->slug.'/reviews',
            'url' => '/product/'.$product->slug,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function overlayPayload(Product $product): array
    {
        $product->loadMissing(['variants', 'images', 'notes', 'category', 'approvedReviews']);

        return $this->productPayload($product);
    }
}
