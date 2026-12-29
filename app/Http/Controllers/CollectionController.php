<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ShowroomService;
use Illuminate\Support\Str;

class CollectionController extends Controller
{
    public function __construct(private readonly ShowroomService $showroom) {}

    public function index()
    {
        $categories = $this->showroom->collectionsCatalogue()
            ->filter(fn (Category $category) => $category->products->isNotEmpty())
            ->values();

        $series = $categories->map(function (Category $category) {
            $items = $category->products
                ->map(fn (Product $product) => $this->showroom->productPayload($product))
                ->values()
                ->all();

            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'count' => count($items),
                'products' => $items,
            ];
        })->values()->all();

        $totalProducts = array_sum(array_column($series, 'count'));

        return view('collections.index', [
            'series' => $series,
            'totalProducts' => $totalProducts,
            'meta' => [
                'title' => 'Collections — RUWAH Fragrances',
                'description' => "Explore all {$totalProducts} RUWAH Fragrances grouped by series.",
                'canonical' => url('/collections'),
                'image' => asset('images/products/ignite.webp'),
                'type' => 'website',
            ],
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->status === 'active', 404);

        $payload = $this->showroom->overlayPayload($product);

        // Visually support 5 gallery positions: use RUWAH's genuine photos first
        // and clearly mark any remaining slots as temporary studio placeholders.
        $gallerySlots = [];
        foreach ($payload['gallery'] as $index => $image) {
            $gallerySlots[] = [
                'index' => $index,
                'isPlaceholder' => false,
                'full' => $image['full'],
                'small' => $image['small'],
                'alt' => $image['alt'],
                'label' => $index === 0 ? 'Bottle' : 'Packaging',
            ];
        }

        $placeholderLabels = [
            'Angle 3 · Studio Placeholder',
            'Angle 4 · Detail Placeholder',
            'Angle 5 · Notes Visual Placeholder',
        ];
        $slotCursor = 0;
        while (count($gallerySlots) < 5) {
            $gallerySlots[] = [
                'index' => count($gallerySlots),
                'isPlaceholder' => true,
                'full' => null,
                'small' => null,
                'alt' => $payload['name'].' temporary gallery placeholder',
                'label' => $placeholderLabels[$slotCursor] ?? 'Temporary Placeholder',
            ];
            $slotCursor++;
        }

        $related = Product::query()
            ->active()
            ->where('id', '!=', $product->id)
            ->with(['category', 'variants', 'images', 'notes', 'approvedReviews'])
            ->orderBy('sort_order')
            ->limit(4)
            ->get()
            ->map(fn (Product $item) => $this->showroom->productPayload($item))
            ->values()
            ->all();

        return view('collections.show', [
            'product' => $payload,
            'gallerySlots' => $gallerySlots,
            'relatedProducts' => $related,
            'meta' => [
                'title' => $payload['name'].' — '.$payload['collection'].' | RUWAH Fragrances',
                'description' => Str::limit($payload['tagline'] ?: strip_tags((string) $payload['description']), 155),
                'canonical' => url('/collections/product/'.$payload['slug']),
                'image' => asset(ltrim((string) ($payload['image'] ?? 'images/brand/ruwah-logo.svg'), '/')),
                'type' => 'product',
            ],
        ]);
    }
}
