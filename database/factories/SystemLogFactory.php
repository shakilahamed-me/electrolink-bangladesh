<?php

namespace Database\Factories;

use App\Models\SystemLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SystemLog>
 */
class SystemLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = SystemLog::class;

    public function definition()
    {
        return [
            'data_id' => $this->faker->numberBetween(1, 100),
            'user_id' => $this->faker->numberBetween(1, 10),
            'user_type' => $this->faker->randomElement(['Admin', 'Seller', 'Customer']),
            'reference_table' => $this->faker->word,
            'note' => $this->faker->text(100),
        ];
    }
}
