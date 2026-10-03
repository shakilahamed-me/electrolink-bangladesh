<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::factory(10)->create(['type'=>'Main']);
        Category::factory(10)->create(['parent_id'=>Category::where('type','Main')->inRandomOrder()->first()->id??null,'type'=>'Sub']);
        Category::factory(10)->create(['parent_id'=>Category::where('type','Sub')->inRandomOrder()->first()->id??null,'type'=>'Normal']);
    }
}
