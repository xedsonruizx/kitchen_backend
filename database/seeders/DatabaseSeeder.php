<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $products = [
            [
                'name' => 'Hamburguesa Clásica',
                'description' => 'Carne 200g, lechuga, tomate, queso',
                'price' => 12.00,
                'category' => 'Platos Fuertes',
                'is_available' => true
            ],
            [
                'name' => 'Pizza Margarita',
                'description' => 'Salsa de tomate, mozzarella, albahaca',
                'price' => 15.50,
                'category' => 'Platos Fuertes',
                'is_available' => true
            ],
            [
                'name' => 'Coca Cola',
                'description' => '355ml',
                'price' => 2.50,
                'category' => 'Bebidas',
                'is_available' => true
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Postre italiano con café',
                'price' => 6.00,
                'category' => 'Postres',
                'is_available' => true
            ],
             [
                'name' => 'Nachos con Queso',
                'description' => 'Totopos con queso fundido y jalapeños',
                'price' => 8.00,
                'category' => 'Entradas',
                'is_available' => true
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
