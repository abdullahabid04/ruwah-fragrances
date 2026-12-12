<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'label',
        'volume_ml',
        'price',
        'compare_at_price',
        'currency',
        'stock_quantity',
        'stock_status',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'volume_ml' => 'integer',
            'price' => 'integer',
            'compare_at_price' => 'integer',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_status', 'in_stock');
    }

    public function isPurchasable(): bool
    {
        return $this->is_active
            && $this->stock_status === 'in_stock'
            && ($this->stock_quantity === null || $this->stock_quantity > 0)
            && $this->product?->status === 'active';
    }

    public function maxPurchasableQuantity(): int
    {
        if (! $this->isPurchasable()) {
            return 0;
        }

        $cap = (int) config('ruwah.max_quantity', 10);

        if ($this->stock_quantity !== null) {
            return max(0, min($cap, $this->stock_quantity));
        }

        return $cap;
    }
}
