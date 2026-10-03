<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Industry;
use App\Models\Solution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $modules = ['Industry', 'Solution', 'Product'];

        foreach ($modules as $module) {
            // Main Categories
            for ($i = 1; $i <= 3; $i++) {
                $main = Category::firstOrCreate([
                    'slug' => Str::slug("$module Main Cat $i"),
                ], [
                    'name' => "$module Main Cat $i",
                    'type' => 'Main',
                    'module' => $module,
                    'status' => 'Active',
                    'sorting' => $i,
                ]);

                // Sub Categories
                for ($j = 1; $j <= 2; $j++) {
                    $sub = Category::firstOrCreate([
                        'slug' => Str::slug("$module Sub Cat $i-$j"),
                    ], [
                        'name' => "$module Sub Cat $i-$j",
                        'type' => 'Sub',
                        'module' => $module,
                        'parent_id' => $main->id,
                        'status' => 'Active',
                        'sorting' => $j,
                    ]);

                    // Child Categories
                    for ($k = 1; $k <= 2; $k++) {
                        $child = Category::firstOrCreate([
                            'slug' => Str::slug("$module Child Cat $i-$j-$k"),
                        ], [
                            'name' => "$module Child Cat $i-$j-$k",
                            'type' => 'Child',
                            'module' => $module,
                            'parent_id' => $sub->id,
                            'status' => 'Active',
                            'sorting' => $k,
                        ]);

                        $slug = Str::slug("$module Item $i-$j-$k");

                        if ($module == 'Product') {
                             \App\Models\Product::firstOrCreate([
                                'slug' => $slug,
                             ], [
                                'name' => "$module Item $i-$j-$k",
                                'category_id' => $main->id,
                                'sub_category_id' => $sub->id,
                                'normal_category_id' => $child->id,
                                'tagline' => "Tagline for $module Item $i-$j-$k",
                                'thumbnail' => null, 
                                'meta_title' => "$module Item $i-$j-$k Meta Title",
                                'meta_key' => "$module, item, $i, $j, $k",
                                'meta_description' => "Meta description for $module Item $i-$j-$k",
                                'short_description' => "Short description for $module Item $i-$j-$k",
                                'status' => 'Active',
                            ]);
                        } else {
                            // Determine Model
                            $model = ($module == 'Industry') ? Industry::class : Solution::class;
                            
                            // Create Entity
                            // Use firstOrCreate on the model
                            $model::firstOrCreate([
                                'slug' => $slug,
                            ], [
                                'title' => "$module Item $i-$j-$k",
                                'category_id' => $main->id,
                                'sub_category_id' => $sub->id,
                                'child_category_id' => $child->id,
                                'description' => "Description for $module Item $i-$j-$k",
                                'status' => 'Active',
                                'sorting' => 0,
                            ]);
                        }
                    }
                }
            }
        }
    }
}
