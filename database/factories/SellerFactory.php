<?php

namespace Database\Factories;

use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Seller>
 */
class SellerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Seller::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'shop_name' => $this->faker->company,
            'address' => $this->faker->address,
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,
            'password' =>'123Abc@',
            'logo' => 'default_logo.png', // You can set a default value for logo
            'nid' => $this->faker->randomNumber(9),
            'trade_license' => strtoupper($this->faker->randomLetter . $this->faker->randomNumber(5)),
            'is_verified' => $this->faker->randomElement(['Verified', 'Pending']),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
