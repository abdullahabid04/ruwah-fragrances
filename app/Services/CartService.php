<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Support\Money;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class CartService
{
    public const SESSION_KEY = 'ruwah.cart';

    /**
     * @return array<int, int> variant id => quantity
     */
    public function raw(): array
    {
        $cart = Session::get(self::SESSION_KEY, []);

        if (! is_array($cart)) {
            return [];
        }

        $clean = [];

        foreach ($cart as $variantId => $quantity) {
            $variantId = (int) $variantId;
            $quantity = (int) $quantity;

            if ($variantId > 0 && $quantity > 0) {
                $clean[$variantId] = $quantity;
            }
        }

        return $clean;
    }

    public function add(int $variantId, int $quantity): void
    {
        $quantity = max(1, $quantity);
        $variant = $this->resolvePurchasableVariant($variantId);
        $max = $variant->maxPurchasableQuantity();

        if ($max < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'This item is currently unavailable.',
            ]);
        }

        $cart = $this->raw();
        $newQuantity = ($cart[$variantId] ?? 0) + $quantity;

        if ($newQuantity > $max) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$max} of this item can be added.",
            ]);
        }

        $cart[$variantId] = $newQuantity;
        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(int $variantId, int $quantity): void
    {
        $cart = $this->raw();

        if (! array_key_exists($variantId, $cart)) {
            return;
        }

        if ($quantity < 1) {
            $this->remove($variantId);

            return;
        }

        $variant = $this->resolvePurchasableVariant($variantId);
        $max = $variant->maxPurchasableQuantity();

        if ($quantity > $max) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$max} of this item can be added.",
            ]);
        }

        $cart[$variantId] = $quantity;
        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(int $variantId): void
    {
        $cart = $this->raw();
        unset($cart[$variantId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Rebuild cart lines from trusted database rows on every read.
     *
     * @return array<int, array<string, mixed>>
     */
    public function lines(): array
    {
        $cart = $this->raw();

        if ($cart === []) {
            return [];
        }

        $variants = ProductVariant::query()
            ->with(['product.category', 'product.images'])
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $lines = [];
        $changed = false;

        foreach ($cart as $variantId => $quantity) {
            /** @var ProductVariant|null $variant */
            $variant = $variants->get($variantId);

            if (! $variant || ! $variant->isPurchasable()) {
                unset($cart[$variantId]);
                $changed = true;

                continue;
            }

            $max = $variant->maxPurchasableQuantity();
            $quantity = min($quantity, $max);

            if ($quantity < 1) {
                unset($cart[$variantId]);
                $changed = true;

                continue;
            }

            if ($quantity !== $cart[$variantId]) {
                $cart[$variantId] = $quantity;
                $changed = true;
            }

            $product = $variant->product;
            $image = $product->primaryImage ?? $product->images->first();

            $lines[] = [
                'variant_id' => $variant->id,
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'collection' => $product->category?->name,
                'variant_label' => $variant->label,
                'sku' => $variant->sku,
                'unit_price' => $variant->price,
                'unit_price_formatted' => Money::format($variant->price, $variant->currency),
                'quantity' => $quantity,
                'line_total' => $variant->price * $quantity,
                'line_total_formatted' => Money::format($variant->price * $quantity, $variant->currency),
                'stock_status' => $variant->stock_status,
                'max_quantity' => $max,
                'image' => $image?->path ?? 'images/brand/ruwah-logo.svg',
                'image_alt' => $image?->alt_text ?? $product->name,
            ];
        }

        if ($changed) {
            Session::put(self::SESSION_KEY, $cart);
        }

        return $lines;
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, count: int, subtotal: int, subtotal_formatted: string, currency: string}
     */
    public function summary(): array
    {
        $lines = $this->lines();
        $subtotal = array_sum(array_column($lines, 'line_total'));
        $count = array_sum(array_column($lines, 'quantity'));

        return [
            'items' => $lines,
            'count' => $count,
            'subtotal' => $subtotal,
            'subtotal_formatted' => Money::format($subtotal),
            'currency' => 'PKR',
        ];
    }

    private function resolvePurchasableVariant(int $variantId): ProductVariant
    {
        $variant = ProductVariant::query()
            ->with('product')
            ->find($variantId);

        if (! $variant || ! $variant->isPurchasable()) {
            throw ValidationException::withMessages([
                'variant_id' => 'This product option is no longer available.',
            ]);
        }

        return $variant;
    }
}
