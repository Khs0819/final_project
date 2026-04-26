<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Type;

class TypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name'  => ['en' => 'T-Shirts', 'ar' => 'قمصان تي شيرت'],
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&h=500&fit=crop&auto=format&q=80',
            ],
            [
                'name'  => ['en' => 'Pants & Jeans', 'ar' => 'بناطيل وجينز'],
                'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&h=500&fit=crop&auto=format&q=80',
            ],
            [
                'name'  => ['en' => 'Jackets', 'ar' => 'جاكيتات'],
                'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&h=500&fit=crop&auto=format&q=80',
            ],
            [
                'name'  => ['en' => 'Shoes & Footwear', 'ar' => 'أحذية'],
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=500&fit=crop&auto=format&q=80',
            ],
            [
                'name'  => ['en' => 'Accessories', 'ar' => 'إكسسوارات'],
                'image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=800&h=500&fit=crop&auto=format&q=80',
            ],
            [
                'name'  => ['en' => 'Sportswear', 'ar' => 'ملابس رياضية'],
                'image' => 'https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=800&h=500&fit=crop&auto=format&q=80',
            ],
        ];

        foreach ($types as $type) {
            Type::create($type);
        }
    }
}
