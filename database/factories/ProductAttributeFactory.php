<?php

namespace Database\Factories;


use App\Models\ProductAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;


class ProductAttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = ProductAttribute::class;

    public function definition()
    {
        return [
            // 'attribute_id' => Item,
            'attribute_value' => $this->faker->word,
        ];
    }
}
