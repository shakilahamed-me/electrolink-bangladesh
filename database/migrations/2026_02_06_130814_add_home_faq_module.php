<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // First, check if "Faq" existing module should be repurposed or kept.
        // User said "keep others faq as well as previous".
        // So I'll add a new "Home Faq" module.
        
        $parentId = DB::table('modules')->insertGetId([
            'name' => 'Home Faq',
            'icon' => 'home', 
            'route' => null,
            'description' => null,
            'parent_id' => null,
            'permission_name' => 'home-faq',
            'sorting' => 11,
            'status' => 'Active',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('modules')->insert([
            [
                'name' => 'Home Faq List',
                'icon' => 'list',
                'route' => 'admin.homeFaq.index',
                'description' => null,
                'parent_id' => $parentId,
                'permission_name' => 'home-faq-list',
                'sorting' => 1,
                'status' => 'Active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Home Faq Add',
                'icon' => 'plus-circle',
                'route' => 'admin.homeFaq.create',
                'description' => null,
                'parent_id' => $parentId,
                'permission_name' => 'home-faq-add',
                'sorting' => 2,
                'status' => 'Active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       // 
    }
};
