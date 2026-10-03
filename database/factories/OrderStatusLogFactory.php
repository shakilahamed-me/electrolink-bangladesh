<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderStatusLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderStatusLog>
 */
class OrderStatusLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = OrderStatusLog::class;

    public function definition()
    {
        return [
            'order_id' =>Order::inRandomOrder()->first()->id??null,
            'order_status_id' =>OrderStatus::inRandomOrder()->first()->id??null,
            'note' => $this->faker->sentence,
            'track_url' => $this->faker->url,
        ];
    }
}
