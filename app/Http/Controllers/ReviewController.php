<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviews) {}

    public function index(Product $product): JsonResponse
    {
        abort_unless($product->status === 'active', 404);
        $product->loadMissing(['notes', 'approvedReviews']);

        return response()->json([
            'product' => [
                'id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
            ],
            'reviews' => $this->reviews->summaryFor($product),
        ]);
    }

    public function store(Request $request, Product $product): JsonResponse
    {
        abort_unless($product->status === 'active', 404);

        $validated = $request->validate([
            'reviewer_name' => ['required', 'string', 'min:2', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:140'],
            'body' => ['required', 'string', 'min:10', 'max:1200'],
        ]);

        $review = $product->reviews()->create([
            'reviewer_name' => trim($validated['reviewer_name']),
            'rating' => (int) $validated['rating'],
            'title' => isset($validated['title']) && trim($validated['title']) !== '' ? trim($validated['title']) : null,
            'body' => trim($validated['body']),
            'is_verified_buyer' => false,
            'status' => ProductReview::STATUS_PENDING,
        ]);

        return response()->json([
            'id' => $review->id,
            'status' => $review->status,
            'message' => 'Thank you. Your review has been submitted and is awaiting moderation.',
        ], 201);
    }
}
