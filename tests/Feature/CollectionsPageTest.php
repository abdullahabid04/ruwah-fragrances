<?php

namespace Tests\Feature;

use App\Models\ProductVariant;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\CollectionsCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CollectionsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogueSeeder::class);
        $this->seed(CollectionsCatalogSeeder::class);
    }

    #[Test]
    public function collections_page_renders_all_four_series_and_fourteen_perfumes_in_authoritative_order(): void
    {
        $response = $this->get('/collections');

        $response->assertOk()
            ->assertSeeInOrder([
                'Signature Series',
                'IGNITE',
                'VOGUE',
                'PRIME',
                'VENOM',
                'Wild Series',
                'GHOST',
                'BLIND',
                'SHADE',
                'TRACE',
                'Vintage Series',
                'AURA',
                'TITAN',
                'TOXIC',
                'FORGE',
                'Cult Series',
                'MAAFIA',
                'KHALEESI',
            ])
            ->assertSee('PKR 3,999')
            ->assertSee('PKR 3,499')
            ->assertSee('PKR 3,799')
            ->assertSee('Add to Cart')
            ->assertDontSee('Dark Raven')
            ->assertDontSee('Alice Scents')
            ->assertDontSee('Elyscents');
    }

    #[Test]
    public function collections_product_detail_page_renders_updated_data_longevity_footnote_and_reviews(): void
    {
        $this->get('/collections/product/vogue')
            ->assertOk()
            ->assertSee('Signature Series')
            ->assertSee('VOGUE')
            ->assertSee('PKR 3,999')
            ->assertSee('Lavender')
            ->assertSee('Orange Blossom')
            ->assertSee('Vanilla')
            ->assertSee('8–10 Hours*')
            ->assertSee('Suggested longevity target')
            ->assertSee('What people say about VOGUE')
            ->assertSee('Write a Review');

        $this->get('/collections/product/maafia')
            ->assertOk()
            ->assertSee('Cult Series')
            ->assertSee('MAAFIA')
            ->assertSee('PKR 3,799')
            ->assertSee('10–12 Hours*')
            ->assertSee('Saffron')
            ->assertSee('Oud');
    }

    #[Test]
    public function new_collections_perfumes_can_be_added_to_cart_without_changing_homepage_shelf_count(): void
    {
        $venomVariant = ProductVariant::where('sku', 'RUW-VENOM-STD')->firstOrFail();

        $this->postJson('/cart', [
            'variant_id' => $venomVariant->id,
            'quantity' => 1,
        ])->assertOk()
            ->assertJsonPath('cart.subtotal', 3999)
            ->assertJsonPath('cart.count', 1);

        // Homepage showroom must still only show the 7 original showroom products
        session()->forget('ruwah.cart');
        $home = $this->get('/');
        $home->assertOk()
            ->assertDontSee('MAAFIA')
            ->assertDontSee('KHALEESI')
            ->assertDontSee('VENOM');
    }
}
