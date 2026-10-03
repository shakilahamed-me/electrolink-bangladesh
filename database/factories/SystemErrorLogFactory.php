<?php

namespace Database\Factories;

use App\Models\SystemErrorLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SystemErrorLog>
 */
class SystemErrorLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = SystemErrorLog::class;

    public function definition()
    {
        return [
            'namespace' => $this->faker->randomElement(['Admin', 'Seller', 'Customer', 'Website']),
            'controller' => $this->faker->word,
            'function' => $this->faker->word,
            'log' => $this->faker->text(200),
            'created_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
