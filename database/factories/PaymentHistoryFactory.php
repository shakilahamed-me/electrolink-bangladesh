<?php

namespace Database\Factories;

use App\Models\Account;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentHistory>
 */
class PaymentHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'reference_id' => null,
            'account_id' => Account::inRandomorder()->first()->id??null,
            'payment_date' => $this->faker->dateTime,
            'transaction_no' => $this->faker->uuid,
            'payment_id' => $this->faker->uuid,
            'note' => $this->faker->text(200),
            'credit' => $this->faker->randomFloat(2, 0, 1000),
            'debit' => $this->faker->randomFloat(2, 0, 1000),
            'attach_file' => null,
            'payment_of' => $this->faker->randomElement(['Admin', 'Seller', 'Customer', 'Order']),
        ];
    }
}
