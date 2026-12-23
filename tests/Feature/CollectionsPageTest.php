<?php

namespace Tests\Feature;

use Database\Seeders\CatalogueSeeder;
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
    }

    #[Test]
    public function collections_page_renders_verified_ruwah_series_without_third_party_brand_data(): void
    {
        $response = $this->get('/collections');

        $response->assertOk()
            ->assertSee('Collections')
            ->assertSee('Vintage Series')
            ->assertSee('Wild Series')
            ->assertSee('Signature Series')
            ->assertSee('Discovery Set')
            ->assertSee('Cult Series')
            ->assertSee('VOGUE')
            ->assertSee('IGNITE')
            ->assertSee('AURA')
            ->assertSee('Add to Cart')
            ->assertDontSee('Dark Raven')
            ->assertDontSee('Alice Scents')
            ->assertDontSee('Elyscents');
    }

    #[Test]
    public function collections_product_detail_page_renders_gallery_placeholders_and_reviews(): void
    {
        $response = $this->get('/collections/product/vogue');

        $response->assertOk()
            ->assertSee('VOGUE')
            ->assertSee('PKR 4,800')
            ->assertSee('Placeholder')
            ->assertSee('What people say about VOGUE')
            ->assertSee('Write a Review')
            ->assertDontSee('Dark Raven');
    }
}
