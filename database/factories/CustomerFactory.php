<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Customer::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'password' => '123Abc@', // You can customize the password
            // 'social_id' => ,
            'dob' => $this->faker->date(),
            'photo' => $this->faker->imageUrl(200, 200, 'people', true),
            'remember_token' => Str::random(10),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
