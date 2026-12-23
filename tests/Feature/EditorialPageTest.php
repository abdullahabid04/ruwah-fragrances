<?php

namespace Tests\Feature;

use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class EditorialPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogueSeeder::class);
    }

    #[Test]
    public function editorial_route_renders_ruwah_scent_stories_in_two_column_layout_with_explore_more_sidebar(): void
    {
        $response = $this->get('/editorial');

        $response->assertOk()
            ->assertSee('Scent Stories')
            ->assertSee('editorial-layout', false)
            ->assertSee('editorial-main', false)
            ->assertSee('editorial-sidebar', false)
            ->assertSee('What is Sillage in Perfume?')
            ->assertSee('Editorial Draft')
            ->assertSee('Explore More')
            ->assertSee('Topic: All')
            ->assertDontSee('Scents N Stories')
            ->assertDontSee('Dark Raven');
    }

    #[Test]
    public function editorial_article_reader_route_renders_and_rejects_unknown_slug(): void
    {
        $this->get('/editorial/what-is-sillage-in-perfume')
            ->assertOk()
            ->assertSee('What is Sillage in Perfume?')
            ->assertSee('Editorial Draft');

        $this->get('/editorial/non-existent-story')->assertNotFound();
    }
}
