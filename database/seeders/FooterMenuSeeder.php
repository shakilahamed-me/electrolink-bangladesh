<?php

namespace Database\Seeders;

use App\Models\FooterMenu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FooterMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FooterMenu::factory(3)->create(['type'=>'Main']);
        FooterMenu::factory(2)->create(['type'=>'Sub','parent_id'=>FooterMenu::inRandomorder()->where('type','Main')->first()->id??null]);
        FooterMenu::factory(2)->create(['type'=>'Sub','parent_id'=>FooterMenu::inRandomorder()->where('type','Main')->first()->id??null]);
        FooterMenu::factory(2)->create(['type'=>'Sub','parent_id'=>FooterMenu::inRandomorder()->where('type','Main')->first()->id??null]);
    }
}
