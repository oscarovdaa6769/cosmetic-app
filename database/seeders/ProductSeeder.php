<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Dewy Veil Serum',
                'description' => 'Lightweight hydration serum.',
                'category' => 'Skincare',
                'price' => 24.00,
                'is_featured' => true,
            ],
            [
                'name' => 'Velvet Lip Tint',
                'description' => 'Soft matte finish.',
                'category' => 'Lip Care',
                'price' => 16.50,
                'is_featured' => true,
            ],
            [
                'name' => 'Cloud Barrier Cream',
                'description' => 'Daily moisture lock.',
                'category' => 'Skincare',
                'price' => 29.00,
                'is_featured' => true,
            ],
            [
                'name' => 'Sun Shield SPF 50',
                'description' => 'Zero white cast.',
                'category' => 'Sun Care',
                'price' => 21.00,
                'is_featured' => true,
            ],
            [
                'name' => 'Silk Cleansing Milk',
                'description' => 'Gentle daily makeup remover.',
                'category' => 'Cleansers',
                'price' => 18.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Honey Lip Mask',
                'description' => 'Overnight softening lip treatment.',
                'category' => 'Lip Care',
                'price' => 15.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Niacinamide Tone Drops',
                'description' => 'Clarifying pore-refining serum.',
                'category' => 'Skincare',
                'price' => 22.50,
                'is_featured' => false,
            ],
            [
                'name' => 'Aqua Mist SPF 45',
                'description' => 'Refreshing UV top-up spray.',
                'category' => 'Sun Care',
                'price' => 23.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Rosehip Gel Cleanser',
                'description' => 'Low-pH foaming wash.',
                'category' => 'Cleansers',
                'price' => 17.50,
                'is_featured' => false,
            ],
            [
                'name' => 'Caffeine Eye Serum',
                'description' => 'Cooling under-eye depuffing roller.',
                'category' => 'Eye Care',
                'price' => 26.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Glaze Lip Oil',
                'description' => 'Non-sticky mirror shine.',
                'category' => 'Lip Care',
                'price' => 19.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Ceramide Night Balm',
                'description' => 'Rich overnight repair cream.',
                'category' => 'Skincare',
                'price' => 32.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Mineral Stick SPF 50',
                'description' => 'Pocket-size targeted sun balm.',
                'category' => 'Sun Care',
                'price' => 20.00,
                'is_featured' => false,
            ],
            [
                'name' => 'Peptide Lash Primer',
                'description' => 'Conditioning base before mascara.',
                'category' => 'Eye Care',
                'price' => 18.50,
                'is_featured' => false,
            ],
            [
                'name' => 'Green Tea Oil Cleanser',
                'description' => 'Melts sunscreen cleanly.',
                'category' => 'Cleansers',
                'price' => 21.50,
                'is_featured' => false,
            ],
            [
                'name' => 'Squalane Glow Essence',
                'description' => 'Plumping prep layer for skin.',
                'category' => 'Skincare',
                'price' => 27.00,
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}