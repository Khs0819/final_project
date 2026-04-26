<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'              => 'Admin',
                'password'          => bcrypt('admin123'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create a sample customer
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name'              => 'Test Customer',
                'password'          => bcrypt('password'),
                'role'              => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // Create additional demo customers for reviews
        $demoCustomers = [
            ['name' => 'Sara Ahmed',   'email' => 'sara@example.com'],
            ['name' => 'Omar Hassan',  'email' => 'omar@example.com'],
            ['name' => 'Lena Khalid',  'email' => 'lena@example.com'],
        ];
        foreach ($demoCustomers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name'              => $customer['name'],
                    'password'          => bcrypt('password'),
                    'role'              => 'customer',
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->call([
            TypeSeeder::class,
            ProductSeeder::class,
            BlogSeeder::class,
            ReviewSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
