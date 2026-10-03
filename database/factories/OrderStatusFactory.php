<?php

namespace Database\Factories;

use App\Models\OrderStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderStatus>
 */
class OrderStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = OrderStatus::class;

    public function definition()
    {
        return [
            'office_label' => $this->faker->word,
            'seller_label' => $this->faker->word,
            'customer_label' => $this->faker->word,
            'bg_color' => $this->faker->hexColor,
            'font_color' => $this->faker->hexColor,
            // 'is_paid' => $this->faker->randomElement(['Yes', 'No']),
            'is_cash_on' => $this->faker->randomElement(['Yes', 'No']),
            'is_cancel' => $this->faker->randomElement(['Yes', 'No']),
            'is_delivered' => $this->faker->randomElement(['Yes', 'No']),
            'is_processing' => $this->faker->randomElement(['Yes', 'No']),
            'is_shipping' => $this->faker->randomElement(['Yes', 'No']),
            'show_for_seller' => $this->faker->randomElement(['Yes', 'No']),
        ];
    }
}
