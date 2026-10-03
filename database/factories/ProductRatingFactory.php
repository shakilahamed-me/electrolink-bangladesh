<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductRating;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductRating>
 */
class ProductRatingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = ProductRating::class;
    public function definition()
    {

        return [
            'product_id' => Product::inRandomorder()->first()->id ?? null,
            'customer_id' => Customer::inRandomorder()->first()->id ?? null,
            'rating' => $this->faker->numberBetween(1, 5),
            'review' => $this->faker->paragraph,
            'created_at' => now(),
            'updated_at' => now(),
        ];

    }
}
