<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Slider>
 */
class SliderFactory extends Factory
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
            'description' => $this->faker->paragraph,
            'slider' => $this->faker->imageUrl(800, 400),
            'target_url' => $this->faker->url,
            'url_type' => $this->faker->randomElement(['_blank', '_self', '_parent', '_top']),
            'sorting' => $this->faker->numberBetween(1, 100),
            'slider_type' => $this->faker->randomElement(['Small', 'Medium', 'Large', 'Normal']),
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
