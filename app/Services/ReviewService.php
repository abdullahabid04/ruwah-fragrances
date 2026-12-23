<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductReview;

class ReviewService
{
    /**
     * Build a product-specific review summary. Uses genuine approved reviews
     * when present; otherwise returns clearly labelled placeholder previews
     * so no placeholder is ever mistaken for a real customer statement.
     *
     * @return array<string, mixed>
     */
    public function summaryFor(Product $product): array
    {
        $approved = $product->relationLoaded('approvedReviews')
            ? $product->approvedReviews
            : $product->reviews()->approved()->latest('id')->get();

        if ($approved->isNotEmpty()) {
            $count = $approved->count();
            $average = round((float) $approved->avg('rating'), 1);
            $distribution = [];

            foreach ([5, 4, 3, 2, 1] as $star) {
                $starCount = $approved->where('rating', $star)->count();
                $distribution[$star] = [
                    'stars' => $star,
                    'count' => $starCount,
                    'percent' => $count > 0 ? (int) round(($starCount / $count) * 100) : 0,
                ];
            }

            return [
                'isPlaceholder' => false,
                'notice' => null,
                'average' => $average,
                'count' => $count,
                'verifiedCount' => $approved->where('is_verified_buyer', true)->count(),
                'distribution' => array_values($distribution),
                'items' => $approved->map(fn (ProductReview $review) => [
                    'id' => $review->id,
                    'author' => $review->reviewer_name,
                    'rating' => $review->rating,
                    'title' => $review->title ?: 'Customer Review',
                    'body' => $review->body,
                    'verified' => $review->is_verified_buyer,
                    'date' => $review->created_at?->format('j M Y') ?? '',
                    'isPlaceholder' => false,
                ])->values()->all(),
            ];
        }

        return $this->placeholderSummary($product);
    }

    /**
     * @return array<string, mixed>
     */
    private function placeholderSummary(Product $product): array
    {
        $name = $product->name;
        $notes = $product->relationLoaded('notes')
            ? $product->notes->pluck('name')->take(3)->implode(', ')
            : '';
        $notesPhrase = $notes !== '' ? " featuring {$notes}" : '';

        $items = [
            [
                'id' => 'placeholder-1',
                'author' => 'Sample Reviewer (Placeholder)',
                'rating' => 5,
                'title' => "Placeholder Preview — {$name} First Impression",
                'body' => "Illustrative sample review for {$name}{$notesPhrase}. Genuine verified RUWAH customer reviews will appear here once published.",
                'verified' => false,
                'date' => 'Placeholder',
                'isPlaceholder' => true,
            ],
            [
                'id' => 'placeholder-2',
                'author' => 'Sample Reviewer (Placeholder)',
                'rating' => 5,
                'title' => "Placeholder Preview — {$name} Wear & Dry-Down",
                'body' => "This placeholder card demonstrates the controlled review browsing layout for {$name}. Submit your own review using Write a Review.",
                'verified' => false,
                'date' => 'Placeholder',
                'isPlaceholder' => true,
            ],
            [
                'id' => 'placeholder-3',
                'author' => 'Sample Reviewer (Placeholder)',
                'rating' => 4,
                'title' => "Placeholder Preview — {$name} Packaging & Presentation",
                'body' => "Temporary preview text for {$name}. Real customer ratings and comments will replace these sample cards automatically upon approval.",
                'verified' => false,
                'date' => 'Placeholder',
                'isPlaceholder' => true,
            ],
        ];

        return [
            'isPlaceholder' => true,
            'notice' => 'Placeholder preview — genuine RUWAH customer reviews will replace these sample entries once published.',
            'average' => 4.7,
            'count' => 3,
            'verifiedCount' => 0,
            'distribution' => [
                ['stars' => 5, 'count' => 2, 'percent' => 67],
                ['stars' => 4, 'count' => 1, 'percent' => 33],
                ['stars' => 3, 'count' => 0, 'percent' => 0],
                ['stars' => 2, 'count' => 0, 'percent' => 0],
                ['stars' => 1, 'count' => 0, 'percent' => 0],
            ],
            'items' => $items,
        ];
    }
}
