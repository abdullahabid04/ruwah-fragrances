<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VariantCommerceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogueSeeder::class);
    }

    #[Test]
    public function live_seeded_catalogue_shows_only_real_database_variants_and_no_invented_sizes(): void
    {
        $response = $this->get('/collections/product/vogue');

        $response->assertOk()
            ->assertSee('Standard')
            ->assertDontSee('15 ml')
            ->assertDontSee('40 ml');
    }

    #[Test]
    public function multiple_size_variants_render_across_popup_and_collections_and_propagate_to_cart_and_order(): void
    {
        $vogue = Product::where('slug', 'vogue')->firstOrFail();
        $vogue->variants()->update(['is_active' => false]);

        $v15 = ProductVariant::create([
            'product_id' => $vogue->id,
            'sku' => 'RUW-VOGUE-15ML',
            'label' => '15 ml Travel Spray',
            'volume_ml' => 15,
            'price' => 1900,
            'currency' => 'PKR',
            'stock_quantity' => 5,
            'stock_status' => 'in_stock',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $v50 = ProductVariant::create([
            'product_id' => $vogue->id,
            'sku' => 'RUW-VOGUE-50ML',
            'label' => '50 ml Eau de Parfum',
            'volume_ml' => 50,
            'price' => 4800,
            'currency' => 'PKR',
            'stock_quantity' => 4,
            'stock_status' => 'in_stock',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 1. Both homepage popup and Collections product detail render both real variants
        $this->get('/product/vogue')
            ->assertOk()
            ->assertSee('15 ml')
            ->assertSee('50 ml')
            ->assertSee('1,900')
            ->assertSee('4,800');

        $this->get('/collections/product/vogue')
            ->assertOk()
            ->assertSee('15 ml')
            ->assertSee('50 ml')
            ->assertSee('1,900')
            ->assertSee('4,800');

        // 2. Cart retains distinct product+variant lines and ignores tampered client price
        $this->postJson('/cart', [
            'variant_id' => $v15->id,
            'quantity' => 2,
            'unit_price' => 1,
        ])->assertOk()->assertJsonPath('cart.subtotal', 3800);

        $this->postJson('/cart', [
            'variant_id' => $v50->id,
            'quantity' => 1,
            'price' => 1,
        ])->assertOk()
            ->assertJsonPath('cart.count', 3)
            ->assertJsonPath('cart.subtotal', 8600)
            ->assertJsonCount(2, 'cart.items');

        // 3. Checkout persists exact variant identity and server-calculated totals
        $this->post('/checkout', [
            'customer_name' => 'Variant Buyer',
            'email' => 'variant@example.com',
            'phone' => '03001234567',
            'address' => 'House 12, Gulberg',
            'city' => 'Lahore',
            'province' => 'Punjab',
            'payment_method' => Order::METHOD_COD,
        ])->assertRedirect();

        $order = Order::where('email', 'variant@example.com')->firstOrFail();

        $this->assertSame(8600, $order->subtotal);
        $this->assertSame(8600, $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'variant_id' => $v15->id,
            'sku' => 'RUW-VOGUE-15ML',
            'variant_label' => '15 ml Travel Spray',
            'unit_price' => 1900,
            'quantity' => 2,
            'line_total' => 3800,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'variant_id' => $v50->id,
            'sku' => 'RUW-VOGUE-50ML',
            'variant_label' => '50 ml Eau de Parfum',
            'unit_price' => 4800,
            'quantity' => 1,
            'line_total' => 4800,
        ]);

        // 4. Updating variant price later does NOT rewrite historical order items
        $v50->update(['price' => 5500]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'variant_id' => $v50->id,
            'unit_price' => 4800,
            'line_total' => 4800,
        ]);
    }
}
