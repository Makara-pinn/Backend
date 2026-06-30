<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => 'password', 'is_admin' => true]
        );

        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Customer Demo', 'password' => 'password']
        );

        $cleansers = Category::updateOrCreate(['slug' => 'cleansers'], [
            'name' => 'Cleansers',
            'description' => 'Gentle daily formulas for clean, soft skin.',
        ]);
        $moisturizers = Category::updateOrCreate(['slug' => 'moisturizers'], [
            'name' => 'Moisturizers',
            'description' => 'Hydrating creams and barrier-supporting skincare.',
        ]);
        $serums = Category::updateOrCreate(['slug' => 'serums'], [
            'name' => 'Serums',
            'description' => 'Targeted treatments for glow, tone, and texture.',
        ]);
        $sunscreen = Category::updateOrCreate(['slug' => 'sunscreen'], [
            'name' => 'Sunscreen',
            'description' => 'Daily SPF protection with lightweight finishes.',
        ]);
        $masks = Category::updateOrCreate(['slug' => 'masks'], [
            'name' => 'Masks',
            'description' => 'Weekly treatments for reset and radiance.',
        ]);

        $products = [
            [$serums->id, 'Vitamin C Glow Serum', 'vitamin-c-glow-serum', 899, 24, 'Brightening serum with vitamin C and botanical extracts.'],
            [$moisturizers->id, 'Hydrating Rose Moisturizer', 'hydrating-rose-moisturizer', 699, 18, 'Silky cream that locks in moisture without feeling heavy.'],
            [$sunscreen->id, 'Glow Sunscreen SPF 50', 'glow-sunscreen-spf-50', 599, 30, 'Lightweight daily SPF with a soft radiant finish.'],
            [$masks->id, 'Rose Clay Mask', 'rose-clay-mask', 499, 15, 'Creamy clay mask that refreshes pores and softens skin.'],
            [$cleansers->id, 'Petal Foam Cleanser', 'petal-foam-cleanser', 399, 28, 'Low-pH cleanser for morning and evening routines.'],
            [$serums->id, 'Niacinamide Dew Drops', 'niacinamide-dew-drops', 799, 20, 'Tone-evening serum for a smoother, clearer look.'],
            [$moisturizers->id, 'Barrier Repair Cream', 'barrier-repair-cream', 749, 16, 'Rich recovery cream with ceramide support.'],
            [$masks->id, 'Overnight Glow Mask', 'overnight-glow-mask', 549, 14, 'Sleep mask that leaves skin plump by morning.'],
        ];

        foreach ($products as [$categoryId, $name, $slug, $price, $stock, $description]) {
            Product::updateOrCreate(['slug' => $slug], [
                'category_id' => $categoryId,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'is_active' => true,
            ]);
        }
    }
}
