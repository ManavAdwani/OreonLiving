<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Faq;
use App\Models\Product;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class ProductFaqAndSettingsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update Website Settings
        WebsiteSetting::set('meta_title_default', 'ORÉON LIVING | Premium Sustainable Handcrafted Home & Living', 'seo');
        WebsiteSetting::set('announcement_bar_text', 'Use FIRST10 to get a flat 10% off on your first order. • Available Pan India', 'announcement');
        WebsiteSetting::set('announcement_bar_enabled', '1', 'announcement');
        WebsiteSetting::set('instagram_url', 'https://www.instagram.com/oreonliving/', 'social');
        WebsiteSetting::set('facebook_url', 'https://www.facebook.com/share/1FV5gSqnms/', 'social');
        WebsiteSetting::set('x_url', 'https://x.com/oreonliving', 'social');
        WebsiteSetting::set('youtube_url', 'https://www.youtube.com/@oreonliving', 'social');
        WebsiteSetting::set('pinterest_url', 'https://pin.it/4WLMp9jMb', 'social');
        WebsiteSetting::set('linkedin_url', 'https://www.linkedin.com/company/oreon-living', 'social');

        // 2. Ensure FIRST10 Coupon Exists
        Coupon::updateOrCreate(
            ['code' => 'FIRST10'],
            [
                'type' => 'percentage',
                'value' => 10.00,
                'minimum_order' => 0,
                'max_discount' => null,
                'max_uses' => null,
                'status' => true,
            ]
        );

        // 3. Seed Product-Specific FAQs for Every Product
        $products = Product::with('category')->get();

        foreach ($products as $product) {
            if ($product->faqs()->exists()) {
                continue;
            }

            $categorySlug = $product->category?->slug ?? '';
            $name = $product->name;

            $items = match (true) {
                str_contains($categorySlug, 'water') => [
                    [
                        'category' => 'Care & Seasoning',
                        'question' => "How do I prepare {$name} before first use?",
                        'answer' => "Fill {$name} with clean water and let it soak overnight for 8 to 10 hours. Discard the first fill, gently rinse with plain water (no soap), and it is ready for naturally chilled drinking water.",
                    ],
                    [
                        'category' => 'Usage & Cooling',
                        'question' => "How cold does water get inside {$name}?",
                        'answer' => 'Because the terracotta walls are micro-porous, natural evaporation gently lowers water temperature by up to 4 to 6°C below ambient room temperature while balancing pH naturally.',
                    ],
                    [
                        'category' => 'Cleaning',
                        'question' => "Can I use dish soap to clean {$name}?",
                        'answer' => 'Never use synthetic detergents or chemical soaps on unglazed terracotta, as clay pores absorb residue. Clean only with lukewarm water, a pinch of rock salt or baking soda, and a soft coir brush.',
                    ],
                ],
                str_contains($categorySlug, 'planter') => [
                    [
                        'category' => 'Drainage & Roots',
                        'question' => "Does {$name} have a drainage hole for healthy roots?",
                        'answer' => 'Yes, our botanical terracotta planters are engineered to breathe and prevent overwatering. Porous clay walls wick excess moisture away so indoor and balcony roots receive natural aeration.',
                    ],
                    [
                        'category' => 'Placement',
                        'question' => "Can {$name} be kept both indoors and outdoors?",
                        'answer' => "Yes. {$name} performs wonderfully on sunny balconies, verandas, and sunlit indoor corners. For hardwood indoor floors, we recommend placing a cork coaster or terracotta saucer underneath.",
                    ],
                    [
                        'category' => 'Maintenance',
                        'question' => "Why do white mineral marks appear on {$name} over time?",
                        'answer' => 'Those subtle white marks are harmless natural salt efflorescence from water and soil breathing through authentic unglazed clay. Gently wipe with diluted vinegar and warm water if you prefer a fresh look.',
                    ],
                ],
                str_contains($categorySlug, 'cookware') => [
                    [
                        'category' => 'Seasoning',
                        'question' => "How should I season {$name} before cooking?",
                        'answer' => "Soak {$name} in water for 6 to 8 hours, let it dry completely, then lightly rub cooking oil on the interior and boil rice starch water once. This strengthens the clay pores for everyday slow cooking.",
                    ],
                    [
                        'category' => 'Stovetop Safety',
                        'question' => "Can I use {$name} on a gas stove?",
                        'answer' => 'Yes. Always start on a low flame for the first 3 to 5 minutes before raising to medium heat. Avoid sudden temperature shocks such as pouring ice water into a hot pot.',
                    ],
                    [
                        'category' => 'Cleaning',
                        'question' => "How do I wash {$name} after cooking?",
                        'answer' => 'Wait for the vessel to cool down completely, then rinse with warm water and scrub gently with a soft brush or coconut coir and a little ash or baking soda. Do not use dishwashers or liquid soap.',
                    ],
                ],
                str_contains($categorySlug, 'serveware') || str_contains($categorySlug, 'tableware') || str_contains($categorySlug, 'tea') || str_contains($categorySlug, 'drinkware') => [
                    [
                        'category' => 'Food Safety',
                        'question' => "Is {$name} safe for hot food and beverages?",
                        'answer' => 'Yes. Crafted from pure alluvial clay with zero lead, cadmium, or synthetic glazes, it is naturally suited for hot chai, curds, desserts, and everyday table service.',
                    ],
                    [
                        'category' => 'Before First Use',
                        'question' => "How do I rinse {$name} before serving?",
                        'answer' => 'Soak in clean water for 2 to 3 hours before first use, rinse gently, and let it air dry completely in a shaded ventilated area.',
                    ],
                    [
                        'category' => 'Care',
                        'question' => "Is {$name} microwave or dishwasher safe?",
                        'answer' => 'We recommend gentle hand washing without chemical detergents and avoiding dishwashers so the natural earthen texture and finish remain intact for years.',
                    ],
                ],
                str_contains($categorySlug, 'diya') || str_contains($categorySlug, 'lamp') => [
                    [
                        'category' => 'Usage',
                        'question' => "How do I stop oil from seeping through {$name}?",
                        'answer' => 'Soak the clay diya in clean water for 2 to 3 hours and air dry thoroughly before pouring ghee or oil. This saturates the pores slightly and significantly extends burn time.',
                    ],
                    [
                        'category' => 'Oil & Wicks',
                        'question' => "Which oil works best with {$name}?",
                        'answer' => 'Pure cow ghee, sesame (til) oil, or cold-pressed mustard oil with cotton wicks work beautifully for a steady, warm ambient flame.',
                    ],
                    [
                        'category' => 'Reuse',
                        'question' => "Can I reuse {$name} for multiple festivals?",
                        'answer' => 'Yes. After cooling, wipe away excess oil and soot with a dry cloth or warm water rinse, dry fully, and store wrapped in tissue for the next occasion.',
                    ],
                ],
                default => [
                    [
                        'category' => 'Craftsmanship',
                        'question' => "Is every {$name} piece unique?",
                        'answer' => 'Yes. Each vessel is handcrafted by skilled Indian artisans on traditional wheels and wood-fired, so subtle variations in tone and texture reflect genuine handmade artistry.',
                    ],
                    [
                        'category' => 'Materials',
                        'question' => "What material is {$name} made from?",
                        'answer' => 'It is made from natural, unglazed riverbed alluvial clay with zero chemical coatings, lead, or cadmium.',
                    ],
                    [
                        'category' => 'Shipping & Care',
                        'question' => "How is {$name} protected during delivery?",
                        'answer' => 'Every piece is wrapped in multi-layer shock-cushioned honeycomb packaging inside reinforced boxes. If damaged in transit, share an unboxing photo within 48 hours for a free replacement.',
                    ],
                ],
            };

            foreach ($items as $index => $faqData) {
                Faq::create([
                    'product_id' => $product->id,
                    'category' => $faqData['category'],
                    'question' => $faqData['question'],
                    'answer' => $faqData['answer'],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]);
            }
        }
    }
}

