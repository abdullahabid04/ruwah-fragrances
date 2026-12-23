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
    public function editorial_route_renders_ruwah_scent_stories_with_draft_articles_and_explore_more_at_bottom(): void
    {
        $response = $this->get('/editorial');

        $response->assertOk()
            ->assertSee('Scent Stories')
            ->assertSee('What is Sillage in Perfume?')
            ->assertSee('Editorial Draft')
            ->assertSeeInOrder([
                'What is Sillage in Perfume?',
                'How to Choose a Signature Scent',
                'Explore More',
                'Topic: All',
            ])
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
