<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Product;
use App\Models\User;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $customerIds = User::where('role', 'customer')->pluck('id')->toArray();

        if (empty($customerIds)) {
            return;
        }

        $productIds = Product::pluck('id')->toArray();

        // Predefined reviews to give each product 2–4 varied ratings
        $ratings = [5, 5, 4, 4, 4, 3, 5, 4, 3, 2, 5, 5, 4, 4, 3, 5, 4, 4, 5, 3,
                    5, 4, 4, 5, 3, 4, 5, 4, 3, 5, 5, 4, 4, 3, 5, 4, 5, 3, 4, 4,
                    5, 4, 4, 5, 3, 5, 4, 4, 5, 4, 3, 5, 4, 4, 5, 3, 4, 5, 4, 5,
                    4, 4, 3, 5, 5, 4, 4, 5, 3, 4, 5, 4, 3, 5, 4, 4, 5, 4, 3, 5,
                    5, 4, 4, 5, 3, 4, 5, 4, 5, 4];

        $ratingIndex = 0;

        foreach ($productIds as $productId) {
            // Each product gets 3 reviews
            for ($i = 0; $i < 3; $i++) {
                $userId = $customerIds[($productId + $i) % count($customerIds)];

                // Skip if this user already reviewed this product
                $exists = Review::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->exists();

                if (!$exists) {
                    Review::create([
                        'review'     => $ratings[$ratingIndex % count($ratings)],
                        'user_id'    => $userId,
                        'product_id' => $productId,
                    ]);
                }

                $ratingIndex++;
            }
        }
    }
}
