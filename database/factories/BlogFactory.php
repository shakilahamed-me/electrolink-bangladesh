<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'slug' => $this->faker->unique()->slug,
            'meta_title' => $this->faker->sentence,
            'meta_keywords' => $this->faker->words(3, true),
            'meta_description' => $this->faker->paragraph,
            'type' => $this->faker->randomElement(['Article','Content']),
        ];
    }
}
