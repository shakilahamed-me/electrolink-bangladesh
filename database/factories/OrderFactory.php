<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */


    public function definition()
    {
        return [
            'order_no' => strtotime(now()).uniqid(),
            'order_date' => now(),
            'customer_id' => Customer::inRandomOrder()->first()??null,
            'address_id' => CustomerAddress::inRandomOrder()->first()??null,
            'product_price' => $this->faker->randomFloat(2, 0, 1000),
            'product_discount' => $this->faker->randomFloat(2, 0, 100),
            'invoice_discount' => $this->faker->randomFloat(2, 0, 100),
            'delivery_charge' => $this->faker->randomFloat(2, 0, 50),
            'commission' => $this->faker->randomFloat(2, 0, 50),
            'is_bkash_paid' => $this->faker->randomElement([0, 1]),
            'is_online_paid' => $this->faker->randomElement([0, 1]),
            'is_cash_on' => $this->faker->randomElement([0, 1]),
            'is_address_printed' => $this->faker->randomElement([0, 1]),
            'is_invoice_printed' => $this->faker->randomElement([0, 1]),
            'is_delivered' => $this->faker->randomElement([0, 1]),
            'is_cancelled' => $this->faker->randomElement([0, 1]),
            'is_proccessing' => $this->faker->randomElement([0, 1]),
            'is_packing' => $this->faker->randomElement([0, 1]),
            'is_shipping' => $this->faker->randomElement([0, 1]),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
