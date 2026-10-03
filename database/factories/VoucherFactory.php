<?php

namespace Database\Factories;

use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voucher>
 */
class VoucherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Voucher::class;

    public function definition()
    {
        return [
            // 'app_id' => 1,
            'name' => $this->faker->name,
            'voucher_code' => $this->faker->randomNumber(3),
            'can_be_used' => $this->faker->randomNumber(3),
            'available' => $this->faker->randomNumber(3), 
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
