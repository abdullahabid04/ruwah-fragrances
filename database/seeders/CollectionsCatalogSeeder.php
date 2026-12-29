<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FragranceNote;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class CollectionsCatalogSeeder extends Seeder
{
    /**
     * Authoritative Collections catalogue data sourced verbatim from
     * "Perfume Collection Page.docx". Preserves existing custom variants,
     * tracked stock quantities, historical orders, and homepage showroom scope.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Signature Series', 'slug' => 'signature-series', 'sort_order' => 1],
            ['name' => 'Wild Series', 'slug' => 'wild-series', 'sort_order' => 2],
            ['name' => 'Vintage Series', 'slug' => 'vintage-series', 'sort_order' => 3],
            ['name' => 'Cult Series', 'slug' => 'cult-series', 'sort_order' => 4],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $model = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'sort_order' => $cat['sort_order'], 'is_active' => true],
            );
            $categoryIds[$cat['slug']] = $model->id;
        }

        // Products already featured on the locked homepage showroom shelf
        $homeSlugs = ['forge', 'prime', 'aura', 'vogue', 'ignite', 'discovery-set', 'curated-set'];

        // Products that have genuine owner-supplied bottle & box WebPs in public/images/products/
        $productsWithOwnerMedia = ['ignite', 'vogue', 'prime', 'aura', 'ghost', 'blind', 'shade', 'forge'];

        $perfumes = [
            // SIGNATURE SERIES (PKR 3,999)
            [
                'category' => 'signature-series',
                'name' => 'IGNITE',
                'slug' => 'ignite',
                'sku' => 'RUW-IGNITE-STD',
                'tagline' => 'Bold, Warm, and Addictive.',
                'description' => 'An indulgent blend of rich tobacco, creamy vanilla, and warm spices, wrapped in smooth cocoa and tonka bean. A captivating fragrance that leaves a memorable impression of confidence and sophistication.',
                'notes' => ['Tobacco Leaf', 'Vanilla', 'Woody Notes'],
                'longevity' => '8–10 Hours*',
                'audience' => 'Men & Women',
                'best_for' => ['Autumn', 'Winter'],
                'price' => 3999,
                'sort_order' => 1,
            ],
            [
                'category' => 'signature-series',
                'name' => 'VOGUE',
                'slug' => 'vogue',
                'sku' => 'RUW-VOGUE-STD',
                'tagline' => 'Elegant, radiant, and empowering.',
                'description' => 'A captivating blend of aromatic lavender, luminous orange blossom, and delicate jasmine, wrapped in creamy vanilla and soft musk. A graceful yet confident fragrance for the woman who embraces her individuality.',
                'notes' => ['Lavender', 'Orange Blossom', 'Vanilla'],
                'longevity' => '8–10 Hours*',
                'audience' => 'Women',
                'best_for' => ['Spring', 'Summer', 'Autumn'],
                'price' => 3999,
                'sort_order' => 2,
            ],
            [
                'category' => 'signature-series',
                'name' => 'PRIME',
                'slug' => 'prime',
                'sku' => 'RUW-PRIME-STD',
                'tagline' => 'Fresh, Powerful, and Distinguished.',
                'description' => 'A vibrant blend of crisp pineapple, sparkling bergamot, and juicy blackcurrant, layered with smoky birch and refined woody accords. A bold yet sophisticated fragrance that embodies confidence, ambition, and timeless masculinity.',
                'notes' => ['Bergamot', 'Pineapple', 'Smoky Birch'],
                'longevity' => '5–6 Hours*',
                'audience' => 'Men',
                'best_for' => ['Spring', 'Summer', 'Autumn'],
                'price' => 3999,
                'sort_order' => 3,
            ],
            [
                'category' => 'signature-series',
                'name' => 'VENOM',
                'slug' => 'venom',
                'sku' => 'RUW-VENOM-STD',
                'tagline' => 'Powerful, Refined, and Commanding.',
                'description' => 'A striking blend of vibrant bergamot, spicy pink pepper, and aromatic davana, unfolding into rich oud, warm white amber, and African rosemary. Finished with smooth leather, sensual musk, and earthy vetiver, this fragrance leaves a bold impression of strength and sophistication.',
                'notes' => ['Bergamot', 'White Amber', 'Musk'],
                'longevity' => '8–10 Hours*',
                'audience' => 'Men & Women',
                'best_for' => ['Autumn', 'Winter'],
                'price' => 3999,
                'sort_order' => 4,
            ],

            // WILD SERIES (PKR 3,499)
            [
                'category' => 'wild-series',
                'name' => 'GHOST',
                'slug' => 'ghost',
                'sku' => 'RUW-GHOST-STD',
                'tagline' => 'Fresh, Aquatic, and Invigorating.',
                'description' => 'An energizing blend of zesty grapefruit, crisp lemon, and cool mint, unfolding into aromatic lavender, jasmine, and smooth woods. Finished with refreshing aquatic accords, warm amber, and sensual musk, this fragrance captures the essence of effortless freshness and confidence.',
                'notes' => ['Mint', 'Aromatic Woods', 'Musk'],
                'longevity' => 'Around 5 Hours*',
                'audience' => 'Men & Women',
                'best_for' => ['All Seasons'],
                'price' => 3499,
                'sort_order' => 1,
            ],
            [
                'category' => 'wild-series',
                'name' => 'BLIND',
                'slug' => 'blind',
                'sku' => 'RUW-BLIND-STD',
                'tagline' => 'Fruity, Radiant, and Captivating.',
                'description' => 'A sparkling blend of exotic passion fruit, juicy citrus, and fresh fruity accords, blooming into delicate peony and elegant florals. Finished with creamy vanilla orchid and warm Italian pine, this fragrance leaves a playful yet unforgettable impression of femininity and charm.',
                'notes' => ['Citrus', 'Floral Accords', 'Vanilla Orchid'],
                'longevity' => '5–6 Hours*',
                'audience' => 'Women',
                'best_for' => ['Spring', 'Summer'],
                'price' => 3499,
                'sort_order' => 2,
            ],
            [
                'category' => 'wild-series',
                'name' => 'SHADE',
                'slug' => 'shade',
                'sku' => 'RUW-SHADE-STD',
                'tagline' => 'Bold, Smoky, and Unapologetic.',
                'description' => 'An intriguing blend of tart raspberry, precious saffron, and aromatic thyme, unfolding into warm olibanum and delicate night-blooming jasmine. Finished with rich leather, black suede, and deep amberwood, this fragrance creates a powerful impression of raw elegance and untamed sophistication.',
                'notes' => ['Saffron', 'Jasmine', 'Leather'],
                'longevity' => '8–9 Hours',
                'audience' => 'Men & Women',
                'best_for' => ['Autumn', 'Winter'],
                'price' => 3499,
                'sort_order' => 3,
            ],
            [
                'category' => 'wild-series',
                'name' => 'TRACE',
                'slug' => 'trace',
                'sku' => 'RUW-TRACE-STD',
                'tagline' => 'Fresh, Delicate, and Enchanting.',
                'description' => 'A sparkling blend of juicy pomegranate, refreshing yuzu, and icy accords, unfolding into elegant peony, magnolia, and delicate lotus flower. Finished with soft musk and warm amber, this fragrance leaves a graceful impression of freshness, femininity, and effortless charm.',
                'notes' => ['Pomegranate', 'Lotus Flower', 'Musk'],
                'longevity' => '4–5 Hours*',
                'audience' => 'Women',
                'best_for' => ['All Season'],
                'price' => 3499,
                'sort_order' => 4,
            ],

            // VINTAGE SERIES (PKR 3,499)
            [
                'category' => 'vintage-series',
                'name' => 'AURA',
                'slug' => 'aura',
                'sku' => 'RUW-AURA-STD',
                'tagline' => 'Floral, Graceful, and Enchanting.',
                'description' => 'A beautiful blend of sparkling mandarin, juicy red berries, and delicate floral accords, unfolding into an elegant bouquet of white gardenia, jasmine, and frangipani. Finished with warm brown sugar and earthy patchouli, this fragrance leaves a charming impression of femininity, elegance, and effortless beauty.',
                'notes' => ['Red Berries', 'Jasmine', 'Patchouli'],
                'longevity' => '7–8 Hours*',
                'audience' => 'Women',
                'best_for' => ['Spring', 'Summer', 'Autumn'],
                'price' => 3499,
                'sort_order' => 1,
            ],
            [
                'category' => 'vintage-series',
                'name' => 'TITAN',
                'slug' => 'titan',
                'sku' => 'RUW-TITAN-STD',
                'tagline' => 'Fresh, Sophisticated, and Magnetic.',
                'description' => 'A refreshing blend of vibrant citrus, crisp grapefruit, and aromatic freshness, unfolding into warm spices and refined woody accords. Finished with rich amber, smooth cedarwood, and creamy sandalwood, this fragrance leaves a timeless impression of confidence, elegance, and understated power.',
                'notes' => ['Grapefruit', 'Nutmeg', 'Amber'],
                'longevity' => '7–9 Hours*',
                'audience' => 'Men',
                'best_for' => ['All Season'],
                'price' => 3499,
                'sort_order' => 2,
            ],
            [
                'category' => 'vintage-series',
                'name' => 'TOXIC',
                'slug' => 'toxic',
                'sku' => 'RUW-TOXIC-STD',
                'tagline' => 'Clean, Refreshing, and Effortlessly Timeless.',
                'description' => 'A refreshing blend of crisp bergamot, green tea, and juicy papaya, unfolding into aromatic cardamom, delicate violet, and warm nutmeg. Finished with sensual musk and soft amber, this fragrance leaves a clean impression of freshness, simplicity, and understated elegance.',
                'notes' => ['Green Tea', 'Cardamom', 'Musk'],
                'longevity' => '4–5 Hours*',
                'audience' => 'Men & Women',
                'best_for' => ['All Season'],
                'price' => 3499,
                'sort_order' => 3,
            ],
            [
                'category' => 'vintage-series',
                'name' => 'FORGE',
                'slug' => 'forge',
                'sku' => 'RUW-FORGE-STD',
                'tagline' => 'Fresh, Bold, and Magnetic.',
                'description' => 'A striking blend of vibrant Calabrian bergamot, spicy Sichuan pepper, and aromatic freshness, unfolding into resinous elemi and smooth woody accords. Finished with rich ambroxan and warm amber woods, this fragrance leaves a powerful impression of confidence, strength, and effortless masculinity.',
                'notes' => ['Bergamot', 'Woody Notes', 'Amber Woods'],
                'longevity' => '6–7 Hours*',
                'audience' => 'Men',
                'best_for' => ['All Season'],
                'price' => 3499,
                'sort_order' => 4,
            ],

            // CULT SERIES (PKR 3,799)
            [
                'category' => 'cult-series',
                'name' => 'MAAFIA',
                'slug' => 'maafia',
                'sku' => 'RUW-MAAFIA-STD',
                'tagline' => 'Deep, Soulful, and Majestic.',
                'description' => 'An opulent blend of rich Arabian oud, warm amber, and delicate rose, unfolding into smoky incense and refined woody accords. Finished with creamy sandalwood, sensual white musk, and earthy patchouli, this fragrance leaves a powerful impression of timeless elegance and distinguished character.',
                'notes' => ['Saffron', 'Oud', 'White Musk'],
                'longevity' => '10–12 Hours*',
                'audience' => 'Men & Women',
                'best_for' => ['Autumn', 'Winter'],
                'price' => 3799,
                'sort_order' => 1,
            ],
            [
                'category' => 'cult-series',
                'name' => 'KHALEESI',
                'slug' => 'khaleesi',
                'sku' => 'RUW-KHALEESI-STD',
                'tagline' => 'Elegant, sensual, and timeless.',
                'description' => 'A graceful blend of delicate rose petals and warm spices, unfolding into a rich floral heart of velvety rose. Finished with creamy sandalwood, soft musk, and warm amber, this fragrance leaves a sophisticated impression of floral elegance and understated luxury.',
                'notes' => ['Rose Petals', 'Floral Accords', 'Amber'],
                'longevity' => '8–10 Hours*',
                'audience' => 'Men & Women',
                'best_for' => ['Autumn', 'Winter', 'Spring'],
                'price' => 3799,
                'sort_order' => 2,
            ],
        ];

        foreach ($perfumes as $data) {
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
                    'data_confidence' => 'owner_supplied_collection_doc',
                    'is_featured' => true,
                    'show_on_home' => in_array($data['slug'], $homeSlugs, true),
                    'status' => 'active',
                    'sort_order' => $data['sort_order'],
                ],
            );

            $existingVariant = ProductVariant::where('sku', $data['sku'])->first();
            if ($existingVariant) {
                $existingVariant->update([
                    'product_id' => $product->id,
                    'price' => $data['price'],
                ]);
            } else {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $data['sku'],
                    'label' => 'Standard',
                    'volume_ml' => null,
                    'price' => $data['price'],
                    'compare_at_price' => null,
                    'currency' => 'PKR',
                    'stock_quantity' => null,
                    'stock_status' => 'in_stock',
                    'is_active' => true,
                    'sort_order' => 0,
                ]);
            }

            if (in_array($data['slug'], $productsWithOwnerMedia, true)) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'is_primary' => true],
                    [
                        'path' => 'images/products/'.$data['slug'].'.webp',
                        'alt_text' => $data['name'].' fragrance bottle',
                        'width' => 1000,
                        'height' => 1000,
                        'sort_order' => 0,
                    ],
                );

                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'is_primary' => false],
                    [
                        'path' => 'images/products/'.$data['slug'].'-box.webp',
                        'alt_text' => $data['name'].' packaging',
                        'width' => 1000,
                        'height' => 1000,
                        'sort_order' => 1,
                    ],
                );
            }

            FragranceNote::where('product_id', $product->id)->delete();
            foreach ($data['notes'] as $index => $note) {
                FragranceNote::create([
                    'product_id' => $product->id,
                    'name' => $note,
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
