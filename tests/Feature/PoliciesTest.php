<?php

namespace Tests\Feature;

use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PoliciesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogueSeeder::class);
    }

    #[Test]
    public function footer_displays_only_terms_and_policies_trigger_and_popup_items(): void
    {
        $response = $this->get('/collections');

        $response->assertOk()
            ->assertSee('Terms and Policies')
            ->assertSee('data-policies-popup', false)
            ->assertSee('Privacy Policy')
            ->assertSee('Refund Policy')
            ->assertSee('Terms of Service')
            ->assertSee('Shipping Policy')
            ->assertSee('Contact Information')
            ->assertSee('Legal Notice')
            ->assertDontSee('Returns &amp; Exchange', false);
    }

    #[Test]
    public function all_six_individual_policy_pages_render_with_authoritative_content(): void
    {
        $expected = [
            'privacy-policy' => ['Privacy Policy', '01. Introduction', 'Kheyaban-e-Amin, Lahore, Pakistan'],
            'refund-policy' => ['Return, Refund &amp; Exchange Policy', '14 days of receiving your order', 'EXCHANGE POLICY'],
            'terms-of-service' => ['Terms &amp; Conditions', 'Islamic Republic of Pakistan', '07. Brand Ownership'],
            'shipping-policy' => ['Shipping &amp; Delivery Policy', 'Rs. 350', '48 hours of receiving your shipment'],
            'contact-information' => ['Contact Information', '+92 309 5021205', 'ruwahfragrancesofficial@gmail.com'],
            'legal-notice' => ['Legal Notice', 'Brand Ownership', 'Lahore, Punjab, Pakistan'],
        ];

        foreach ($expected as $slug => $snippets) {
            $response = $this->get("/policies/{$slug}");
            $response->assertOk();
            foreach ($snippets as $snippet) {
                $response->assertSee($snippet, false);
            }
        }

        $this->get('/policies/unknown-policy')->assertNotFound();
    }
}
