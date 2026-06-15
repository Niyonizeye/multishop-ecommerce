<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CommissionSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@shop.com'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        foreach ([
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Electronic gadgets and devices'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion and apparel'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Books and literature'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'description' => 'Home decor and gardening'],
            ['name' => 'Sports', 'slug' => 'sports', 'description' => 'Sports and fitness equipment'],
            ['name' => 'Beauty', 'slug' => 'beauty', 'description' => 'Beauty and personal care'],
        ] as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category + ['status' => 'active']);
        }

        CommissionSetting::firstOrCreate(
            ['seller_id' => null],
            ['rate' => 10.00, 'is_active' => true, 'note' => 'Global default commission rate']
        );
    }
}
