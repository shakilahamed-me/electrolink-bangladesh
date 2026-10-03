<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Module>
 */
class ModuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Module::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'icon' => 'circle',
            'route' => $this->faker->randomElement(['admin.dashboard', 'admin.role.create', 'admin.category.create']),
            'description' => $this->faker->optional()->paragraph,
            'sorting' => $this->faker->numberBetween(1, 100),
            'parent_id' => null, // Define the parent relationship later
            'permission_name' => $this->faker->optional()->word,
            'status' => $this->faker->randomElement(['Active', 'Inactive']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
