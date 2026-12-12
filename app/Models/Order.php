<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const METHOD_COD = 'order_for_review';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_AWAITING_PROOF = 'awaiting_payment_proof';

    public const PAYMENT_UNDER_REVIEW = 'payment_under_review';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_REJECTED = 'payment_rejected';

    protected $fillable = [
        'number',
        'token',
        'customer_name',
        'email',
        'phone',
        'address',
        'city',
        'province',
        'notes',
        'subtotal',
        'shipping_total',
        'total',
        'currency',
        'payment_method',
        'payment_status',
        'payment_proof_path',
        'payment_proof_name',
        'payment_proof_mime',
        'payment_proof_size',
        'payment_submitted_at',
        'payment_reviewed_at',
        'payment_reviewed_by',
        'payment_rejection_reason',
        'status',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_total' => 'integer',
            'total' => 'integer',
            'payment_proof_size' => 'integer',
            'payment_submitted_at' => 'datetime',
            'payment_reviewed_at' => 'datetime',
            'placed_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentReviews(): HasMany
    {
        return $this->hasMany(PaymentReview::class);
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function isBankTransfer(): bool
    {
        return $this->payment_method === self::METHOD_BANK_TRANSFER;
    }

    public function paymentMethodLabel(): string
    {
        return $this->isBankTransfer() ? 'Bank Transfer' : 'Cash on Delivery';
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_AWAITING_PROOF => 'Awaiting payment proof',
            self::PAYMENT_UNDER_REVIEW => 'Payment under review',
            self::PAYMENT_PAID => 'Payment verified',
            self::PAYMENT_REJECTED => 'Payment proof rejected',
            default => $this->isBankTransfer() ? 'Payment pending' : 'Payment on delivery',
        };
    }

    /**
     * COD follows the existing path. Bank transfer may not be fulfilled until a
     * reviewer has verified the transfer.
     */
    public function isFulfilmentReady(): bool
    {
        if (! $this->isBankTransfer()) {
            return true;
        }

        return $this->payment_status === self::PAYMENT_PAID;
    }
}
