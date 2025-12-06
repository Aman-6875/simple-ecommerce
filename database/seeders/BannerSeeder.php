<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'image' => 'slider/slide1.png', // Assuming stored in storage/app/public/slider or similar usage
                'title' => 'Premium Nuts & Dates',
                'text' => 'Exquisite selection of almonds, walnuts, and dates.',
                'link' => route('products.index'),
                'sort_order' => 1,
            ],
            [
                'image' => 'slider/slide2.png',
                'title' => 'Premium Honey & Nuts',
                'text' => 'Nature’s golden sweetness, directly to your home.',
                'link' => route('products.index'),
                'sort_order' => 2,
            ],
            [
                'image' => 'slider/slide3.png',
                'title' => 'Healthy Lifestyle',
                'text' => 'Finest cold-pressed oils and natural ingredients.',
                'link' => route('products.index'),
                'sort_order' => 3,
            ],
        ];

        foreach ($banners as $banner) {
            \App\Models\Banner::create($banner);
        }
    }
}
