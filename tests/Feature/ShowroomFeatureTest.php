<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ShowroomService;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('feature')]
class ShowroomFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CatalogueSeeder::class);
    }

    #[Test]
    public function homepage_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('THE RUWAH SHOWROOM');
        $response->assertSee('Ruwah Fragrances');
        $response->assertSee('More than a fragrance. An expression of who you are.');
        $response->assertSee('SELECT A FRAGRANCE TO DISCOVER ITS STORY');
        $response->assertSee('World of RUWAH');
        $response->assertSee('Editorial');
        $response->assertSee('data-active-product-meta', false);
        $response->assertDontSee('data-shelf-plaque', false);
        $response->assertDontSee('data-filter-row', false);
        $response->assertSee('Terms and Policies');
        $response->assertSee('Privacy Policy');
        $response->assertSee('Refund Policy');
        $response->assertSee('Terms of Service');
        $response->assertSee('Shipping Policy');
        $response->assertSee('Contact Information');
        $response->assertSee('Legal Notice');
        $response->assertDontSee('Returns &amp; Exchange', false);
        $response->assertDontSee('>FAQs<', false);
        $response->assertSee('Presence, Refined.');
        $response->assertSee('2026 RUWAH FRAGRANCES');
        $response->assertSee('data-shelf', false);
    }

    #[Test]
    public function all_seven_source_observed_products_appear_in_showroom(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach (['AURA', 'FORGE', 'IGNITE', 'PRIME', 'VOGUE', 'DISCOVERY SET', 'CURATED SET'] as $product) {
            $response->assertSee($product);
        }
    }

    #[Test]
    public function product_deep_links_render_price_and_standard_option(): void
    {
        foreach (['aura', 'forge', 'ignite', 'prime', 'vogue', 'discovery-set', 'curated-set'] as $slug) {
            $response = $this->get("/product/{$slug}");

            $response->assertOk();
            $response->assertSee('PKR');
            $response->assertSee('Standard');
            $response->assertSee('id="overlay-variant-select"', false);
            $response->assertDontSee('<p class="glass-price" id="overlay-price">PKR 0</p>', false);
        }
    }

    #[Test]
    public function approved_collection_routes_render_and_vintage_is_not_a_top_level_filter(): void
    {
        foreach (['discovery-set', 'cult-series', 'wild-series', 'signature-series'] as $slug) {
            $this->get("/collections/{$slug}")->assertOk();
        }

        $this->get('/collections/vintage-series')->assertNotFound();
    }

    #[Test]
    public function search_is_handled_client_side(): void
    {
        $this->get('/search?q=aura')->assertNotFound();
    }

    #[Test]
    public function inactive_products_are_excluded_from_navigation_counts(): void
    {
        $category = Category::where('slug', 'wild-series')->firstOrFail();

        Product::create([
            'category_id' => $category->id,
            'name' => 'Inactive Test Product',
            'slug' => 'inactive-test-product',
            'status' => 'inactive',
        ]);

        $response = $this->get('/');

        $response->assertDontSee('Inactive Test Product');
        $response->assertDontSee('collections-menu', false);
        $response->assertDontSee('nav-dropdown__toggle', false);

        $collections = $this->get('/collections');
        $collections->assertOk();
        $collections->assertDontSee('Inactive Test Product');
        $this->assertMatchesRegularExpression(
            '/data-series-filter="wild-series"[\s\S]*?Wild Series\s*<span>2<\/span>/',
            $collections->content(),
        );
    }

    #[Test]
    public function overlay_renders_multiple_real_variants_and_uses_an_available_default(): void
    {
        $product = Product::where('slug', 'aura')->firstOrFail();
        $standard = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        $standard->update(['volume_ml' => 30, 'stock_status' => 'out_of_stock', 'stock_quantity' => null]);

        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'TEST-AURA-50',
            'label' => 'Test 50 ml',
            'volume_ml' => 50,
            'price' => 4500,
            'currency' => 'PKR',
            'stock_quantity' => 2,
            'stock_status' => 'in_stock',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $payload = app(ShowroomService::class)->overlayPayload($product->fresh());

        $this->assertCount(2, $payload['variants']);
        $this->assertSame('TEST-AURA-50', $payload['sku']);
        $this->assertSame(4500, $payload['price']);
        $this->assertSame(2, $payload['maxQuantity']);

        $response = $this->get('/product/aura');

        $response->assertOk();
        $response->assertSee('Size / option');
        $response->assertSee('Test 50 ml');
        $response->assertSee('50 ml');
        $response->assertSee('4,500');
        $this->assertMatchesRegularExpression(
            '/value="'.$payload['variantId'].'"\s+selected/',
            $response->content(),
        );
    }

    #[Test]
    public function inactive_variants_are_not_exposed_as_purchase_options(): void
    {
        $product = Product::where('slug', 'aura')->firstOrFail();
        $standard = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        $standard->update(['is_active' => false]);

        $payload = app(ShowroomService::class)->overlayPayload($product->fresh());

        $this->assertSame([], $payload['variants']);
        $this->assertNull($payload['variantId']);
        $this->assertSame('', $payload['priceFormatted']);
        $this->assertSame(0, $payload['maxQuantity']);

        $response = $this->get('/product/aura');

        $response->assertOk();
        $response->assertSee('Currently unavailable');
        $response->assertDontSee('RUW-AURA-STD');
        $response->assertDontSee('<p class="glass-price" id="overlay-price">PKR 0</p>', false);
    }

    #[Test]
    public function untracked_out_of_stock_variants_have_zero_purchasable_quantity(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        $variant->update(['stock_status' => 'out_of_stock', 'stock_quantity' => null]);

        $this->assertFalse($variant->fresh()->isPurchasable());
        $this->assertSame(0, $variant->fresh()->maxPurchasableQuantity());

        $payload = app(ShowroomService::class)->overlayPayload($variant->product);

        $this->assertSame(0, $payload['maxQuantity']);

        $response = $this->get('/product/aura');

        $response->assertOk();
        $response->assertSee('Currently unavailable');
        $response->assertSee('Add to cart');
    }

    #[Test]
    public function cart_rejects_unavailable_variants_and_never_trusts_submitted_prices(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        $variant->update(['stock_status' => 'out_of_stock', 'stock_quantity' => null]);

        $this->postJson('/cart', [
            'variant_id' => $variant->id,
            'quantity' => 1,
            'unit_price' => 1,
        ])->assertUnprocessable();

        $this->assertSame([], session('ruwah.cart', []));
    }

    #[Test]
    public function cart_enforces_stock_and_rebuilds_lines_from_current_database_values(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        $variant->update(['stock_quantity' => 2]);

        $this->postJson('/cart', [
            'variant_id' => $variant->id,
            'quantity' => 3,
            'unit_price' => 1,
        ])->assertUnprocessable();

        $this->postJson('/cart', [
            'variant_id' => $variant->id,
            'quantity' => 2,
            'unit_price' => 1,
        ])->assertOk()->assertJsonPath('cart.subtotal', 7600)->assertJsonPath('cart.count', 2);

        $variant->update(['price' => 4000, 'stock_quantity' => 1]);

        $this->getJson('/cart')
            ->assertOk()
            ->assertJsonPath('items.0.quantity', 1)
            ->assertJsonPath('items.0.unit_price', 4000)
            ->assertJsonPath('subtotal', 4000);
    }

    #[Test]
    public function cart_quantity_can_be_updated_and_removed(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();

        $this->postJson('/cart', ['variant_id' => $variant->id, 'quantity' => 1])->assertOk();
        $this->patchJson("/cart/{$variant->id}", ['quantity' => 3])
            ->assertOk()
            ->assertJsonPath('cart.count', 3);
        $this->deleteJson("/cart/{$variant->id}")
            ->assertOk()
            ->assertJsonPath('cart.count', 0)
            ->assertJsonPath('cart.items', []);
    }

    #[Test]
    public function checkout_creates_an_order_with_snapshots_and_decrements_tracked_stock(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        $variant->update(['stock_quantity' => 3]);
        session()->put('ruwah.cart', [$variant->id => 2]);

        $response = $this->post('/checkout', $this->checkoutPayload());

        $response->assertRedirect();
        $this->assertSame([], session('ruwah.cart', []));

        $order = Order::where('customer_name', 'Test Customer')->firstOrFail();

        $this->assertSame(7600, $order->subtotal);
        $this->assertSame(0, $order->shipping_total);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('pending', $order->status);
        $this->assertSame(1, $variant->fresh()->stock_quantity);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'sku' => 'RUW-AURA-STD',
            'unit_price' => 3800,
            'quantity' => 2,
            'line_total' => 7600,
        ]);

        $this->get(route('order.show', ['order' => $order->number, 'token' => $order->token]))
            ->assertOk()
            ->assertSee($order->number);
        $this->get(route('order.show', ['order' => $order->number, 'token' => 'invalid']))->assertNotFound();
    }

    #[Test]
    public function checkout_rejects_items_that_become_unavailable(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        session()->put('ruwah.cart', [$variant->id => 2]);
        $variant->update(['stock_status' => 'out_of_stock', 'stock_quantity' => null]);

        $this->from('/checkout')->post('/checkout', $this->checkoutPayload())
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
    }

    #[Test]
    public function checkout_requires_the_order_for_review_payment_method(): void
    {
        $variant = ProductVariant::where('sku', 'RUW-AURA-STD')->firstOrFail();
        session()->put('ruwah.cart', [$variant->id => 1]);

        $this->from('/checkout')->post('/checkout', $this->checkoutPayload(['payment_method' => 'card']))
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    #[Test]
    public function contact_form_persists_a_message_and_redirects(): void
    {
        $response = $this->from('/connect')->post('/connect', [
            'first_name' => 'Ayesha',
            'last_name' => 'Khan',
            'email' => 'Ayesha@Example.com',
            'phone' => '03001234567',
            'message' => 'I am interested in the Curated Set. Please contact me.',
        ]);

        $response->assertRedirect('/connect');
        $response->assertSessionHas('contact_sent', true);
        $this->assertDatabaseHas('contact_messages', [
            'first_name' => 'Ayesha',
            'last_name' => 'Khan',
            'email' => 'ayesha@example.com',
            'status' => 'new',
        ]);
    }

    #[Test]
    public function world_and_connect_pages_render(): void
    {
        $this->get('/the-world-of-ruwah')->assertOk();
        $this->get('/connect')->assertOk();
    }

    /**
     * @return array<string, string>
     */
    private function checkoutPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '03001234567',
            'address' => 'House 1, Street 2',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'payment_method' => 'order_for_review',
            'notes' => 'Order for review',
        ], $overrides);
    }
}
