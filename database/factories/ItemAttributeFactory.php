<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemAttribute;
use Illuminate\Database\Eloquent\Factories\Factory;


class ItemAttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = ItemAttribute::class;

    public function definition()
    {
        return [
            'item_id' =>Item::inRandomorder()->first()->id??null,
            'attribute' => $this->faker->word,
            'type' => $this->faker->randomElement(['text']),
        ];
    }
}
