<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\ShowroomService;
use Illuminate\Support\Str;

class ShowroomController extends Controller
{
    public function __construct(
        private readonly ShowroomService $showroom,
        private readonly CartService $cart,
    ) {}

    public function index()
    {
        return $this->render();
    }

    public function collection(string $slug)
    {
        abort_unless($this->showroom->isValidFilter($slug), 404);

        return $this->render(null, $slug);
    }

    public function product(Product $product)
    {
        abort_unless($product->status === 'active', 404);

        return $this->render($product);
    }

    private function render(?Product $initialProduct = null, ?string $focusCollection = null)
    {
        $categories = $this->showroom->catalogue();
        $shelf = $this->showroom->shelf($categories);
        $products = $shelf['products'];
        $filters = $shelf['filters'];
        $cartSummary = $this->cart->summary();

        if ($initialProduct) {
            $initialProduct->loadMissing(['category', 'variants', 'images', 'notes']);
        }

        $overlayProduct = $initialProduct
            ? $this->showroom->overlayPayload($initialProduct)
            : null;

        $requestedFilter = $focusCollection ?? request()->query('collection');
        $initialFilter = $this->showroom->isValidFilter($requestedFilter) ? $requestedFilter : 'all';

        // A deep-linked product always opens against the full shelf so the
        // bottle is present behind the overlay.
        if ($initialProduct) {
            $initialFilter = 'all';
        }

        $initialActive = $this->initialActiveIndex($products, $initialProduct, $initialFilter);
        $meta = $this->meta($initialProduct, $initialFilter, $filters, count($products));

        return view('showroom', [
            'categories' => $categories,
            'products' => $products,
            'filters' => $filters,
            'shelf' => $shelf,
            'initialFilter' => $initialFilter,
            'initialActive' => $initialActive,
            'initialProductId' => $initialProduct?->id,
            'overlayProduct' => $overlayProduct,
            'cartSummary' => $cartSummary,
            'meta' => $meta,
            'productCount' => count($products),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $products
     */
    private function initialActiveIndex(array $products, ?Product $initialProduct, string $filter): int
    {
        if ($products === []) {
            return 0;
        }

        if ($initialProduct) {
            $index = collect($products)->search(
                fn (array $product) => (int) $product['id'] === $initialProduct->id
            );

            return $index === false ? 0 : $index;
        }

        if ($filter !== 'all') {
            $filtered = collect($products)->where('collectionSlug', $filter)->values();

            if ($filtered->isNotEmpty()) {
                $centre = $filtered[intdiv($filtered->count(), 2)];
                $index = collect($products)->search(
                    fn (array $product) => $product['id'] === $centre['id']
                );

                return $index === false ? 0 : $index;
            }
        }

        return intdiv(count($products), 2);
    }

    /**
     * @param  array<int, array<string, mixed>>  $filters
     * @return array<string, string|null>
     */
    private function meta(?Product $product, string $filter, array $filters, int $productCount): array
    {
        if ($product) {
            return [
                'title' => $product->name.' — '.$product->category->name.' | RUWAH Fragrances',
                'description' => Str::limit($product->tagline ?: strip_tags((string) $product->description), 155),
                'canonical' => url('/product/'.$product->slug),
                'image' => asset($product->images->firstWhere('is_primary', true)?->path ?? $product->images->first()?->path ?? 'images/brand/ruwah-logo.svg'),
                'type' => 'product',
            ];
        }

        $label = collect($filters)->firstWhere('slug', $filter)['label'] ?? 'All Collections';

        return [
            'title' => $filter === 'all'
                ? 'RUWAH Fragrances — Presence Redefined'
                : $label.' — RUWAH Fragrances',
            'description' => "One illuminated shelf. {$productCount} creations. Discover the RUWAH signature on a single floating fragrance shelf. Presence, redefined.",
            'canonical' => $filter === 'all' ? url('/') : url('/collections/'.$filter),
            'image' => asset('images/products/ignite.webp'),
            'type' => 'website',
        ];
    }
}
