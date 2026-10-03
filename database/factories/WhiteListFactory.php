<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Product;
use App\Models\WhiteList;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FooterMenu>
 */
class WhiteListFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = WhiteList::class;

    public function definition()
    {
        return [
            'customer_id' => Customer::inRandomorder()->first()->id??null,
            'customer_ip' => $this->faker->ipv4,
            'product_id' =>Product::inRandomorder()->first()->id??null,
        ];
    }
}
