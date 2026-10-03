<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Union;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerAddress>
 */
class CustomerAddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = CustomerAddress::class;


    public function definition()
    {
        return [
            'customer_id' => Customer::inRandomorder()->first()->id??null,
            'union_id' => Union::inRandomorder()->first()->id??null,
            'name' => $this->faker->name,
            'phone' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'address_type' => $this->faker->randomElement(['Delivery', 'Billing']),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
