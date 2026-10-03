<?php

namespace Database\Factories;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Size;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariation>
 */
class ProductVariationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = ProductVariation::class;

    public function definition()
    {
        return [
            'product_id' => Product::inRandomOrder()->first()->id??null,
            'size_id' => Size::inRandomOrder()->first()->id??null,
            'color_id' => Color::inRandomOrder()->first()->id??null,
            'photo' => $this->faker->imageUrl(200, 200), // Generate a random image URL
            'sku' => $this->faker->unique()->ean13, // Generate a unique SKU
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
