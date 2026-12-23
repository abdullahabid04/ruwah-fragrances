<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductReview;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogueSeeder::class);
    }

    #[Test]
    public function product_reviews_endpoint_returns_clearly_labelled_placeholders_when_none_approved(): void
    {
        $response = $this->getJson('/product/vogue/reviews');

        $response->assertOk()
            ->assertJsonPath('product.slug', 'vogue')
            ->assertJsonPath('reviews.isPlaceholder', true)
            ->assertJsonCount(3, 'reviews.items');

        $this->assertStringContainsString('Placeholder', $response->json('reviews.notice'));
    }

    #[Test]
    public function submitting_a_review_stores_it_as_pending_and_does_not_publish_automatically(): void
    {
        $response = $this->postJson('/product/vogue/reviews', [
            'reviewer_name' => 'Zainab Tariq',
            'rating' => 5,
            'title' => 'Elegant floral finish',
            'body' => 'Smooth lavender and vanilla opening that wears cleanly through the evening.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', ProductReview::STATUS_PENDING);

        $this->assertDatabaseHas('product_reviews', [
            'reviewer_name' => 'Zainab Tariq',
            'rating' => 5,
            'status' => ProductReview::STATUS_PENDING,
        ]);

        // Pending review must not appear publicly before moderation approval
        $this->getJson('/product/vogue/reviews')
            ->assertOk()
            ->assertJsonPath('reviews.isPlaceholder', true);
    }

    #[Test]
    public function approved_genuine_reviews_replace_placeholders(): void
    {
        $product = Product::where('slug', 'vogue')->firstOrFail();

        ProductReview::create([
            'product_id' => $product->id,
            'reviewer_name' => 'Ayesha R.',
            'rating' => 5,
            'title' => 'Refined and lasting',
            'body' => 'Wore VOGUE all day at the office and the dry-down stayed soft and warm.',
            'is_verified_buyer' => true,
            'status' => ProductReview::STATUS_APPROVED,
            'reviewed_at' => now(),
        ]);

        $this->getJson('/product/vogue/reviews')
            ->assertOk()
            ->assertJsonPath('reviews.isPlaceholder', false)
            ->assertJsonPath('reviews.count', 1)
            ->assertJsonPath('reviews.average', 5)
            ->assertJsonPath('reviews.items.0.author', 'Ayesha R.');
    }

    #[Test]
    public function homepage_popup_includes_in_place_read_reviews_link_and_reviews_pane(): void
    {
        $response = $this->get('/product/vogue');

        $response->assertOk()
            ->assertSee('Read Reviews')
            ->assertSee('data-overlay-reviews-open', false)
            ->assertSee('data-overlay-view="reviews"', false)
            ->assertSee('Back to details')
            ->assertSee('Write a Review');
    }
}
