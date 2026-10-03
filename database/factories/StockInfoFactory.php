<?php

namespace Database\Factories;

use App\Models\ProductVariation;
use App\Models\StockInfo;
use Illuminate\Database\Eloquent\Factories\Factory;


class StockInfoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = StockInfo::class;


    public function definition()
    {
        return [
            'variation_id' => ProductVariation::inRandomOrder()->first()->id??null,
            'quantity' => $this->faker->numberBetween(1, 100),
            'sell_rate' => $this->faker->randomFloat(2, 1, 100),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
