<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call([
            SiteInfoSeeder::class,
            AdminSeeder::class,
            NewAdminMenuSeeder::class,
            UnitSeeder::class,
        ]);
    }
}
