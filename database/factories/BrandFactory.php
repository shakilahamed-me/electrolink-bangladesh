<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brand>
 */
class BrandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Brand::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'logo' => $this->faker->imageUrl(200, 100),
            'slug' => $this->faker->unique()->slug,
            'meta_title' => $this->faker->sentence,
            'meta_keywords' => $this->faker->words(3, true),
            'meta_description' => $this->faker->paragraph,
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
