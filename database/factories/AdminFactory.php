<?php

namespace Database\Factories;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Admin::class;

    public function definition()
    {
        return [
            'first_name' => 'Al',
            'last_name' => 'Mamun',
            'email' => 'admin@uniqueprime.com.bd',
            'phone' => '01612423280',
            'password' => '123Abc@', // You can customize the password
            'role_id' => Role::inRandomorder()->first()->id??null,
            'photo' => $this->faker->imageUrl(200, 200, 'people', true),
            'address' => $this->faker->text(200),
            'status' => $this->faker->randomElement(['Active' ]),
            'remember_token' => Str::random(10),
        ];
    }
}
