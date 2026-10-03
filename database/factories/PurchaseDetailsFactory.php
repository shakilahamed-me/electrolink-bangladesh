<?php

namespace Database\Factories;

use App\Models\PurchaseDetails;
use App\Models\Purchase;
use App\Models\StockInfo;
use Illuminate\Database\Eloquent\Factories\Factory;


class PurchaseDetailsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = PurchaseDetails::class;


    public function definition()
    {
        return [
            'purchase_id' => Purchase::inRandomOrder()->first()->id??null,
            'stock_id' => StockInfo::inRandomOrder()->first()->id??null,
            'quantity' => $this->faker->numberBetween(0, 100),
            'sold_quantity' => $this->faker->numberBetween(0, 100),
            'transfer_quantity' => $this->faker->numberBetween(0, 100),
            'return_quantity' => $this->faker->numberBetween(0, 100),
            'sell_rate' => $this->faker->randomFloat(2, 1, 100),
            'purchase_rate' => $this->faker->randomFloat(2, 1, 100),
            'purchase_price' => $this->faker->randomFloat(2, 1, 1000),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
