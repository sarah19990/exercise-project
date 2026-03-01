<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            $images = [
                "example-product-{$product->id}.jpg",
                "example-product-{$product->id}-black.jpg",
                "example-product-{$product->id}-white.jpg",
            ];

            foreach ($images as $image) {
                ProductImage::firstOrCreate([
                    'product_id' => $product->id,
                    'image' => $image,
                ]);
            }
        }
    }
}