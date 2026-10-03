<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         $this->call([
            SiteInfoSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            AdminSeeder::class,
            AboutUsSeeder::class,
            BannerSeeder::class,
            BrandSeeder::class,
            SliderSeeder::class,
            CategorySeeder::class,
            UnitSeeder::class,
            ContactUsSeeder::class,
            CustomerSeeder::class,
            ModuleSeeder::class,
            ProductSeeder::class,
            ProductAttributeSeeder::class,
            ProductVariationSeeder::class,
            SystemErrorLogSeeder::class,
            SystemLogSeeder::class,
            FooterMenuSeeder::class,
            BlogSeeder::class,
            ProductRatingSeeder::class,
        ]);
    }
}
