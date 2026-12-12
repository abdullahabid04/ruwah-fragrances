<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FragranceNote;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    /**
     * Catalogue values are source-observed (owner HTML snapshots + public product
     * pages) and remain pending owner verification. See docs/CONTENT_VERIFICATION.md.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Vintage Series',
                'slug' => 'vintage-series',
                'sort_order' => 1,
                'source_url' => 'https://ruwahfragrances.com/product-category/vintage-series/',
            ],
            [
                'name' => 'Wild Series',
                'slug' => 'wild-series',
                'sort_order' => 2,
                'source_url' => 'https://ruwahfragrances.com/product-category/wild-series/',
            ],
            [
                'name' => 'Signature Series',
                'slug' => 'signature-series',
                'sort_order' => 3,
                'source_url' => 'https://ruwahfragrances.com/product-category/signature-series/',
            ],
            [
                'name' => 'Discovery Set',
                'slug' => 'discovery-set',
                'sort_order' => 4,
                'source_url' => 'https://ruwahfragrances.com/product-category/discovery-set/',
            ],
            [
                'name' => 'Cult Series',
                'slug' => 'cult-series',
                'sort_order' => 5,
                'source_url' => 'https://ruwahfragrances.com/product-category/cult-series/',
            ],
        ];

        $categoryIds = [];

        foreach ($categories as $category) {
            $model = Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true],
            );
            $categoryIds[$category['slug']] = $model->id;
        }

        $products = [
            [
                'category' => 'vintage-series',
                'name' => 'FORGE',
                'slug' => 'forge',
                'tagline' => 'Bold, grounded, and dependable.',
                'description' => 'A fresh and magnetic fragrance combining sparkling bergamot with aromatic spices and warm woody notes.',
                'audience' => 'Men',
                'longevity' => '8–10 Hours',
                'best_for' => ['Daily Wear', 'Office', 'Casual Outings', 'Evening'],
                'notes' => ['Bergamot', 'Pepper', 'Lavender', 'Vetiver', 'Ambroxan', 'Cedar'],
                'price' => 3800,
                'sku' => 'RUW-FORGE-STD',
                'source_reference' => '1172',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'category' => 'vintage-series',
                'name' => 'PRIME',
                'slug' => 'prime',
                'tagline' => 'Driven, disciplined, and ambitious.',
                'description' => 'A vibrant fusion of fresh citrus, juicy pineapple, and smoky woods, crafted for leaders who leave a lasting impression.',
                'audience' => 'Men',
                'longevity' => '8–10 Hours',
                'best_for' => ['Office', 'Daily Wear', 'Business Meetings', 'All Seasons'],
                'notes' => ['Bergamot', 'Pineapple', 'Blackcurrant', 'Birch', 'Oakmoss', 'Musk'],
                'price' => 4800,
                'sku' => 'RUW-PRIME-STD',
                'source_reference' => '1168',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'category' => 'wild-series',
                'name' => 'AURA',
                'slug' => 'aura',
                'tagline' => 'Refined, elegant, and timeless.',
                'description' => 'A delicate bouquet of luminous florals and sweet fruits, radiating elegance, charm, and femininity.',
                'audience' => 'Women',
                'longevity' => '6–8 Hours',
                'best_for' => ['Daytime', 'Brunch', 'Spring & Summer', 'Special Occasions'],
                'notes' => ['Pear Blossom', 'Gardenia', 'Jasmine', 'Frangipani', 'Brown Sugar', 'Patchouli'],
                'price' => 3800,
                'sku' => 'RUW-AURA-STD',
                'source_reference' => '1173',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'category' => 'wild-series',
                'name' => 'VOGUE',
                'slug' => 'vogue',
                'tagline' => 'Modern, expressive, and distinctive.',
                'description' => 'A sophisticated harmony of aromatic lavender, radiant orange blossom, and smooth vanilla for the woman who lives freely.',
                'audience' => 'Women',
                'longevity' => '8–10 Hours',
                'best_for' => ['Office', 'Evening', 'Parties', 'All Seasons'],
                'notes' => ['Lavender', 'Orange Blossom', 'Jasmine Sambac', 'Vanilla', 'Cedarwood', 'Musk'],
                'price' => 4800,
                'sku' => 'RUW-VOGUE-STD',
                'source_reference' => '1174',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'category' => 'signature-series',
                'name' => 'IGNITE',
                'slug' => 'ignite',
                'tagline' => 'Confident, magnetic, and unforgettable.',
                'description' => 'A rich and captivating blend of warm tobacco, creamy vanilla, and exotic spices that defines timeless luxury.',
                'audience' => 'Unisex',
                'longevity' => '08–10 Hours',
                'best_for' => ['Evening Wear', 'Winter', 'Formal Occasions', 'Date Nights'],
                'notes' => ['Tobacco Leaf', 'Vanilla', 'Tonka Bean', 'Cacao', 'Dried Fruits'],
                'price' => 4800,
                'sku' => 'RUW-IGNITE-STD',
                'source_reference' => '1167',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'category' => 'discovery-set',
                'name' => 'DISCOVERY SET',
                'slug' => 'discovery-set',
                'tagline' => null,
                'description' => 'Discover the House of RUWAH, one fragrance at a time. Curate your own set of three 5 ml testers and experience the personalities behind each collection before choosing your signature. A refined introduction for those who believe every fragrance should feel personal.',
                'audience' => 'Men · Women · Unisex',
                'longevity' => null,
                'best_for' => ['Finding Your Signature', 'Exploring the Collection', 'Travel', 'Gifting'],
                'notes' => [],
                'price' => 1600,
                'sku' => 'RUW-DISCOVERY-SET-STD',
                'source_reference' => '1357',
                'sort_order' => 1,
                'is_featured' => false,
            ],
            [
                'category' => 'cult-series',
                'name' => 'CURATED SET',
                'slug' => 'curated-set',
                'tagline' => null,
                'description' => 'Craft your own collection. The Curated Set allows you to handpick your favourite RUWAH fragrances and create a selection that reflects your personality, occasions, and style. A bespoke experience designed for those who believe presence is personal.',
                'audience' => 'Everyone',
                'longevity' => null,
                'best_for' => ['Personal Collection', 'Gifting', 'Couples', 'Exploring the House'],
                'notes' => [],
                'price' => 6000,
                'sku' => 'RUW-CURATED-SET-STD',
                'source_reference' => '1517',
                'sort_order' => 1,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $data) {
            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $categoryIds[$data['category']],
                    'name' => $data['name'],
                    'tagline' => $data['tagline'],
                    'description' => $data['description'],
                    'audience' => $data['audience'],
                    'longevity' => $data['longevity'],
                    'best_for' => $data['best_for'],
                    'source_reference' => $data['source_reference'],
                    'source_url' => 'https://ruwahfragrances.com/product/'.$data['slug'].'/',
                    'data_confidence' => 'source_observed_pending_owner_verification',
                    'is_featured' => $data['is_featured'],
                    'status' => 'active',
                    'sort_order' => $data['sort_order'],
                ],
            );

            ProductVariant::updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'product_id' => $product->id,
                    'label' => 'Standard',
                    'volume_ml' => null,
                    'price' => $data['price'],
                    'compare_at_price' => null,
                    'currency' => 'PKR',
                    'stock_quantity' => null,
                    'stock_status' => 'in_stock',
                    'is_active' => true,
                    'sort_order' => 0,
                ],
            );

            /*
            | Primary media. IGNITE, AURA, VOGUE and PRIME ship the owner-supplied
            | bottle-only packshots (v1.5). FORGE, DISCOVERY SET and CURATED SET
            | have no owner packshot in the v1.5 upload and keep their verified
            | source media until the owner supplies a replacement.
            */
            $ownerPackshots = ['ignite', 'aura', 'vogue', 'prime'];

            $mainSources = [
                'aura' => ['2026/06', 'AURA'],
                'forge' => ['2026/06', 'FORGE'],
                'ignite' => ['2026/06', 'IGNITE'],
                'prime' => ['2026/06', 'PRIME'],
                'vogue' => ['2026/06', 'VOGUE'],
                'discovery-set' => ['2026/07', 'Testers'],
                'curated-set' => ['2026/07', 'FOR-HIM'],
            ];
            [$mainFolder, $mainFile] = $mainSources[$data['slug']];

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'path' => 'images/products/'.$data['slug'].'.webp',
                    'alt_text' => $data['name'].' fragrance bottle',
                    'width' => 1000,
                    'height' => 1000,
                    'source_url' => in_array($data['slug'], $ownerPackshots, true)
                        ? null
                        : "https://ruwahfragrances.com/wp-content/uploads/{$mainFolder}/{$mainFile}.webp",
                    'sort_order' => 0,
                ],
            );

            $secondarySources = [
                'aura' => ['AURA-BOX', '2026/06'],
                'forge' => ['FORGE-BOX', '2026/06'],
                'ignite' => ['IGNITE-BOX', '2026/06'],
                'prime' => ['PRIME-BOX', '2026/06'],
                'vogue' => ['VOGUE-BOX', '2026/06'],
                'curated-set' => ['FOR-HER', '2026/07'],
            ];

            if (isset($secondarySources[$data['slug']])) {
                [$fileName, $folder] = $secondarySources[$data['slug']];

                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'is_primary' => false],
                    [
                        'path' => 'images/products/'.$data['slug'].'-box.webp',
                        'alt_text' => $data['name'].' packaging',
                        'width' => 1000,
                        'height' => 1000,
                        'source_url' => in_array($data['slug'], $ownerPackshots, true)
                            ? null
                            : "https://ruwahfragrances.com/wp-content/uploads/{$folder}/{$fileName}.webp",
                        'sort_order' => 1,
                    ],
                );
            }

            foreach ($data['notes'] as $index => $note) {
                FragranceNote::updateOrCreate(
                    ['product_id' => $product->id, 'name' => $note],
                    ['sort_order' => $index],
                );
            }
        }
    }
}
