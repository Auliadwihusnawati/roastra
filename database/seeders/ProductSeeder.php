<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Espresso Single Shot',
                'description' => 'Espresso murni dengan crema tebal yang kaya rasa. Dibuat dari biji kopi Arabika pilihan.',
                'price' => 18000,
                'category' => 'espresso',
                'stock' => 100,
                'image' => 'products/espresso_single.png',
                'is_available' => true,
            ],
            [
                'name' => 'Espresso Double Shot',
                'description' => 'Dua shot espresso untuk sensasi kopi yang lebih kuat dan intens.',
                'price' => 24000,
                'category' => 'espresso',
                'stock' => 100,
                'image' => 'products/espresso_double.png',
                'is_available' => true,
            ],
            [
                'name' => 'Americano',
                'description' => 'Espresso yang dicampur air panas, menghasilkan rasa kopi yang clean dan bold.',
                'price' => 22000,
                'category' => 'espresso',
                'stock' => 100,
                'image' => 'products/americano_coffee.png',
                'is_available' => true,
            ],
            [
                'name' => 'V60 Pour Over',
                'description' => 'Kopi manual brew dengan metode V60. Menghasilkan kopi dengan clarity dan kejelasan rasa.',
                'price' => 28000,
                'category' => 'manual_brew',
                'stock' => 50,
                'image' => 'products/v60_pourover.png',
                'is_available' => true,
            ],
            [
                'name' => 'French Press',
                'description' => 'Metode seduh full immersion yang menghasilkan body kopi yang tebal dan rich.',
                'price' => 26000,
                'category' => 'manual_brew',
                'stock' => 50,
                'image' => 'products/french_press.png',
                'is_available' => true,
            ],
            [
                'name' => 'Caffe Latte',
                'description' => 'Espresso dengan susu steamed yang creamy. Perpaduan sempurna kopi dan susu.',
                'price' => 28000,
                'category' => 'milk_based',
                'stock' => 100,
                'image' => 'products/caffe_latte.png',
                'is_available' => true,
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso dengan susu steamed dan foam tebal. Klasik yang tak pernah gagal.',
                'price' => 28000,
                'category' => 'milk_based',
                'stock' => 100,
                'image' => 'products/cappuccino.png',
                'is_available' => true,
            ],
            [
                'name' => 'Caramel Macchiato',
                'description' => 'Espresso dengan susu vanilla dan drizzle karamel. Manis dan lezat.',
                'price' => 32000,
                'category' => 'milk_based',
                'stock' => 80,
                'image' => 'products/caramel_macchiato.png',
                'is_available' => true,
            ],
            [
                'name' => 'Matcha Latte',
                'description' => 'Matcha premium Jepang dengan susu steamed. Segar dan earthy.',
                'price' => 30000,
                'category' => 'non_coffee',
                'stock' => 60,
                'image' => 'products/matcha_latte.png',
                'is_available' => true,
            ],
            [
                'name' => 'Coklat Panas',
                'description' => 'Coklat premium dengan susu panas. Cocok untuk yang tidak minum kopi.',
                'price' => 26000,
                'category' => 'non_coffee',
                'stock' => 80,
                'image' => 'products/coklat_panas.png',
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
