<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Category: Honey & Ghee
        $honeyGhee = Category::where('slug', 'honey-ghee')->first();
        if ($honeyGhee) {
            Product::create([
                'category_id' => $honeyGhee->id,
                'title' => 'Sundarban Natural Honey',
                'slug' => 'sundarban-natural-honey',
                'price' => 1200.00, // BDT context generally, but using $ currently
                'description' => '100% Raw and Organic Honey collected from deep within the Sundarbans. Rich in antioxidants and potential health benefits.',
                'image_url' => 'products/honey_jar_1764948844304.png',
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $honeyGhee->id,
                'title' => 'Premium Cow Ghee',
                'slug' => 'premium-cow-ghee',
                'price' => 1500.00,
                'description' => 'Pure homemade style cow ghee with authentic aroma and grainy texture.',
                'image_url' => 'products/ghee_jar_1764948866920.png',
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $honeyGhee->id,
                'title' => 'Black Seed Honey (Kalojira)',
                'slug' => 'black-seed-honey',
                'price' => 1400.00,
                'description' => 'Collected during the Black Seed flowering season. Distinct taste and high medicinal value.',
                'image_url' => 'products/honey_jar_1764948844304.png', // Reusing honey image
                'is_active' => true,
            ]);
        }

        // Category: Organic Oil
        $oil = Category::where('slug', 'organic-oil')->first();
        if ($oil) {
            Product::create([
                'category_id' => $oil->id,
                'title' => 'Wood Pressed Mustard Oil',
                'slug' => 'wood-pressed-mustard-oil',
                'price' => 350.00,
                'description' => 'Cold pressed in wooden ghani to retain natural nutrients and pungent aroma.',
                'image_url' => 'products/mustard_oil_1764948901166.png',
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $oil->id,
                'title' => 'Extra Virgin Coconut Oil',
                'slug' => 'extra-virgin-coconut-oil',
                'price' => 650.00,
                'description' => 'Cold pressed from fresh coconut milk. Ideal for hair, skin, and dietary consumption.',
                'image_url' => 'products/mustard_oil_1764948901166.png', // Reusing oil image
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $oil->id,
                'title' => 'Black Seed Oil',
                'slug' => 'black-seed-oil',
                'price' => 950.00,
                'description' => 'Pure cold pressed black seed oil. Known as a cure for everything except death.',
                'image_url' => 'products/mustard_oil_1764948901166.png', // Reusing oil image
                'is_active' => true,
            ]);
        }

        // Category: Dates & Nuts
        $dates = Category::where('slug', 'dates-nuts')->first();
        if ($dates) {
            Product::create([
                'category_id' => $dates->id,
                'title' => 'Premium Medjoul Dates',
                'slug' => 'premium-medjoul-dates',
                'price' => 1800.00,
                'description' => 'Large, soft, and sweet dates directly imported. The king of dates.',
                'image_url' => 'products/dates_bowl_1764948924410.png',
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $dates->id,
                'title' => 'Mixed Nuts (Premium)',
                'slug' => 'mixed-nuts-premium',
                'price' => 1250.00,
                'description' => 'A healthy mix of Cashews, Almonds, Pistachios, and Walnuts.',
                'image_url' => 'products/mixed_nuts_1764948947408.png',
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $dates->id,
                'title' => 'Ajwa Dates',
                'slug' => 'ajwa-dates',
                'price' => 1600.00,
                'description' => 'Authentic Ajwa dates from Madinah. Soft texture and distinct flavor.',
                'image_url' => 'products/dates_bowl_1764948924410.png', // Reusing dates image
                'is_active' => true,
            ]);
        }

        // Category: Spices & Herbs
        $spices = Category::where('slug', 'spices-herbs')->first();
        if ($spices) {
            Product::create([
                'category_id' => $spices->id,
                'title' => 'Organic Turmeric Powder',
                'slug' => 'organic-turmeric-powder',
                'price' => 250.00,
                'description' => 'High curcumin content, ground from sun-dried turmeric roots.',
                'image_url' => 'products/spices_powder_1764948971947.png',
                'is_active' => true,
            ]);
            Product::create([
                'category_id' => $spices->id,
                'title' => 'Chili Powder (Premium)',
                'slug' => 'chili-powder-premium',
                'price' => 300.00,
                'description' => 'No artificial color. Pure and spicy dried red chili powder.',
                'image_url' => 'products/spices_powder_1764948971947.png',
                'is_active' => true,
            ]);
        }
    }
}
