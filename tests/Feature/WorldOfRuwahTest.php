<?php

namespace Tests\Feature;

use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class WorldOfRuwahTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogueSeeder::class);
    }

    #[Test]
    public function world_of_ruwah_page_preserves_authoritative_content_and_section_order(): void
    {
        $response = $this->get('/the-world-of-ruwah');

        $response->assertOk();
        $response->assertSeeInOrder([
            'THE WORLD OF RUWAH',
            'A World Beyond Fragrance.',
            'Some impressions are made before a single word is spoken.',
            'About Ruwah',
            'Meet the Founder',
            'Shuja ur Rehman',
            'The RUWAH Difference',
            'Crafted with Intention',
            'Made to Leave an Impression',
            'Luxury Within Reach',
            'More Than a Fragrance',
            'A fragrance is more than what you wear.',
            'It is part of what you leave behind.',
            'A Growing Presence, One Impression at a Time',
            'Growing Through Word of Mouth',
            'Connecting with the Next Generation',
            'Every Pop-Up, A New Story',
            'What We Believe In',
            'Our Mission',
            'Our Vision',
            'Our Promise',
        ]);
    }
}
