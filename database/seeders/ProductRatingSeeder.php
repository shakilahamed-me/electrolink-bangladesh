<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductRating;
use Illuminate\Database\Seeder;

class ProductRatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::all();

        foreach ($products as $product) {
            ProductRating::factory(random_int(5,20))->create(['product_id' => $product->id]);
        }
    }
}
