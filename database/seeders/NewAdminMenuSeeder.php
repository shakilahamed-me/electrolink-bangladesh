<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewAdminMenuSeeder extends Seeder
{
    public function run()
    {
        // Industries Menu
        $industryParent = Module::create([
            'name' => 'Industries',
            'route' => null,
            'status' => 'Active',
            'parent_id' => null,
            'icon' => 'layers',
            'sorting' => 5,
        ]);

        Module::create([
            'name' => 'Industry List',
            'route' => 'admin.industries.index',
            'status' => 'Active',
            'parent_id' => $industryParent->id,
            'icon' => 'circle',
            'sorting' => 1,
        ]);
        Module::create([
            'name' => 'Main Category',
            'route' => 'admin.industry.category.main.index',
            'status' => 'Active',
            'parent_id' => $industryParent->id,
            'icon' => 'circle',
            'sorting' => 2,
        ]);
        Module::create([
            'name' => 'Sub Category',
            'route' => 'admin.industry.category.sub.index',
            'status' => 'Active',
            'parent_id' => $industryParent->id,
            'icon' => 'circle',
            'sorting' => 3,
        ]);
        Module::create([
            'name' => 'Child Category',
            'route' => 'admin.industry.category.child.index',
            'status' => 'Active',
            'parent_id' => $industryParent->id,
            'icon' => 'circle',
            'sorting' => 4,
        ]);

        // Solutions Menu
        $solutionParent = Module::create([
            'name' => 'Solutions',
            'route' => null,
            'status' => 'Active',
            'parent_id' => null,
            'icon' => 'check-square',
            'sorting' => 6,
        ]);

        Module::create([
            'name' => 'Solution List',
            'route' => 'admin.solutions.index',
            'status' => 'Active',
            'parent_id' => $solutionParent->id,
            'icon' => 'circle',
            'sorting' => 1,
        ]);
        Module::create([
            'name' => 'Main Category',
            'route' => 'admin.solution.category.main.index',
            'status' => 'Active',
            'parent_id' => $solutionParent->id,
            'icon' => 'circle',
            'sorting' => 2,
        ]);
        Module::create([
            'name' => 'Sub Category',
            'route' => 'admin.solution.category.sub.index',
            'status' => 'Active',
            'parent_id' => $solutionParent->id,
            'icon' => 'circle',
            'sorting' => 3,
        ]);
        Module::create([
            'name' => 'Child Category',
            'route' => 'admin.solution.category.child.index',
            'status' => 'Active',
            'parent_id' => $solutionParent->id,
            'icon' => 'circle',
            'sorting' => 4,
        ]);
        
        // Products Menu (Assuming it might not exist or needs update, but user said "3 new menu")
        // If "Products" exists, I shouldn't duplicate it. 
        // I'll check if exists.
        
        $productParent = Module::where('name', 'Products')->first();
        if (!$productParent) {
            $productParent = Module::create([
                'name' => 'Products',
                'route' => null,
                'status' => 'Active',
                'parent_id' => null,
                'icon' => 'box',
                'sorting' => 4,
            ]);
            
             Module::create([
                'name' => 'Product List',
                'route' => 'admin.product.index', // Assuming
                'status' => 'Active',
                'parent_id' => $productParent->id,
                'icon' => 'circle',
                'sorting' => 1,
            ]);
             Module::create([
                'name' => 'Main Category',
                'route' => 'admin.category.main.index',
                'status' => 'Active',
                'parent_id' => $productParent->id,
                'icon' => 'circle',
                'sorting' => 2,
            ]);
            Module::create([
                'name' => 'Sub Category',
                'route' => 'admin.category.sub.index',
                'status' => 'Active',
                'parent_id' => $productParent->id,
                'icon' => 'circle',
                'sorting' => 3,
            ]);
            Module::create([
                'name' => 'Child Category',
                'route' => 'admin.category.child.index',
                'status' => 'Active',
                'parent_id' => $productParent->id,
                'icon' => 'circle',
                'sorting' => 4,
            ]);
        }
    }
}
