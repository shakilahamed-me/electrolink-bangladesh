<?php

namespace Database\Factories;


use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;


class PurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Purchase::class;


    public function definition()
    {
        return [
            'purchase_date' => $this->faker->date,
            'manual_invoice' => $this->faker->word,
            'discount_percent' => $this->faker->randomFloat(2, 0, 100),
            'invoice_discount' => $this->faker->randomFloat(2, 0, 100),
            'product_discount' => $this->faker->randomFloat(2, 0, 100),
            'tax_percent' => $this->faker->randomFloat(2, 0, 100),
            'tax_amount' => $this->faker->randomFloat(2, 0, 100),
            'shipping_charge' => $this->faker->randomFloat(2, 0, 100),
            'total_amount' => $this->faker->randomFloat(2, 0, 1000),
            'paid' => $this->faker->randomFloat(2, 0, 1000),
            'due' => $this->faker->randomFloat(2, 0, 1000),
            'status' => $this->faker->randomElement(['Active' ]),
        ];
    }
}
