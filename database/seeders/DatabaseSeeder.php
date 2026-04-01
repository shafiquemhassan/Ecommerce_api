<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a regular user
        User::factory()->create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => \Hash::make('password'),
            'role' => 'user'
        ]);

        // 2. Create an admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => \Hash::make('password'),
            'role' => 'admin'
        ]);

        // 3. Create products
        \App\Models\Product::create([
            'name' => 'Wireless Headphones',
            'description' => 'Noise-cancelling premium headphones.',
            'price' => 199.99,
            'stock' => 50
        ]);

        \App\Models\Product::create([
            'name' => 'Smart Watch',
            'description' => 'Feature-rich smartwatch with heart rate monitor.',
            'price' => 249.99,
            'stock' => 30
        ]);

        \App\Models\Product::create([
            'name' => 'Laptop Pro 16',
            'description' => 'Powerful laptop for professionals.',
            'price' => 1499.00,
            'stock' => 15
        ]);
    }
}
