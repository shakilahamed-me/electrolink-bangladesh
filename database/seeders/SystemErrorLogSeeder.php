<?php

namespace Database\Seeders;

use App\Models\SystemErrorLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemErrorLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SystemErrorLog::factory(10)->create();
    }
}
