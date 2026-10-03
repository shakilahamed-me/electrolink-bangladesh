<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Category::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'slug' => $this->faker->unique()->slug,
            'image' => $this->faker->imageUrl(200, 100),
            'meta_title' => $this->faker->sentence,
            'meta_keywords' => $this->faker->words(3, true),
            'meta_description' => $this->faker->paragraph,
            // 'parent_id' => null, // You can customize this as needed
            // 'type' => $this->faker->randomElement(['Main', 'Sub', 'Normal']),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
