<?php
// database/seeders/ProductSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Beginner Pen',
                'description' => 'Perfect starter pen for calligraphy beginners',
                'price' => 15.00,
                'category' => 'pens',
                'stock' => 50,
                'image' => 'images/Classic_Dip_Pen_Set.webp'
            ],
            [
                'name' => 'Royal Blue Ink',
                'description' => 'Premium quality royal blue ink',
                'price' => 12.00,
                'category' => 'inks',
                'stock' => 30,
                'image' => 'images/Vibrant_Ink_Collection.webp'
            ],
            // Add more products...
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}