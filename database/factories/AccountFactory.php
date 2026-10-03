<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => null,
            'account_holder_name' => $this->faker->name,
            'account_number' => $this->faker->bankAccountNumber,
            'branch' => $this->faker->company,
            'routing_number' => $this->faker->randomNumber(9),
            'balance' => $this->faker->randomFloat(2, 0, 10000),
            'opening_balance' => $this->faker->randomFloat(2, 0, 10000),
            'account_type' => $this->faker->randomElement(['Checking', 'Savings']),
            'user_type' => $this->faker->randomElement(['Admin', 'Seller']),
        ];
    }
}
