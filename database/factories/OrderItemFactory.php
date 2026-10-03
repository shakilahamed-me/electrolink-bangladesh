<?php

namespace Database\Factories;

use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Seller;
use App\Models\StockInfo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = OrderItem::class;

    public function definition()
    {
        return [
            'seller_id' =>Seller::inRandomorder()->first()??null,
            'order_id' => Order::inRandomorder()->first()??null,
            'stock_id' => Order::inRandomorder()->first()??null,
            'quantity' => $this->faker->randomNumber(2),
            'purchase_rate' => $this->faker->randomFloat(2, 0, 100),
            'sell_rate' => $this->faker->randomFloat(2, 0, 100),
            'sell_price' => $this->faker->randomFloat(2, 0, 100),
            'discount' => $this->faker->randomFloat(2, 0, 50),
            'commission' => $this->faker->randomFloat(2, 0, 50),
            'is_free' => $this->faker->randomElement([0, 1]),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
