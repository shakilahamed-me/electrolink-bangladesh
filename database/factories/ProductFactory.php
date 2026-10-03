<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Unit;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Product::class;

    public function definition()
    {
        return [
            'unit_id' => Unit::inRandomOrder()->first()->id??null,
            'category_id' => Category::where('type','Main')->inRandomOrder()->first()->id??null,
            'sub_category_id' => Category::where('type','Sub')->inRandomOrder()->first()->id??null,
            'normal_category_id' => Category::where('type','Normal')->inRandomOrder()->first()->id??null,
            'brand_id' => Brand::inRandomOrder()->first()->id??null,
            'name' => $this->faker->word,
            'slug' => $this->faker->slug,
            'thumbnail' => $this->faker->imageUrl(),
            'meta_title' => $this->faker->sentence,
            'meta_key' => $this->faker->words(5, true),
            'meta_description' => $this->faker->paragraph,
            'has_discount' => $this->faker->boolean,
            'discount' => $this->faker->randomFloat(2, 0, 100),
            'discount_start_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'discount_end_at' => $this->faker->dateTimeBetween('now', '+1 year'),
            'has_size_variety' => $this->faker->boolean,
            'has_color_variety' => $this->faker->boolean,
            'status' => $this->faker->randomElement(['Active']),
        ];
    }
}
