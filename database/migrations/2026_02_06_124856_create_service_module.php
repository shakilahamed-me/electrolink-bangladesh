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
        // Check if Service module exists
        $serviceModule = DB::table('modules')->where('name', 'Service')->first();

        if ($serviceModule) {
            // Unhide/Activate existing
            DB::table('modules')->where('id', $serviceModule->id)->update(['status' => 'Active', 'deleted_at' => null]);
             DB::table('modules')->where('parent_id', $serviceModule->id)->update(['status' => 'Active', 'deleted_at' => null]);
        } else {
             // Create new
            $parentId = DB::table('modules')->insertGetId([
                'name' => 'Service',
                'icon' => 'server',
                'route' => null,
                'description' => null,
                'parent_id' => null,
                'permission_name' => 'service',
                'sorting' => 1,
                'status' => 'Active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            DB::table('modules')->insert([
                [
                    'name' => 'Service List',
                    'icon' => 'list',
                    'route' => 'admin.service.index',
                    'description' => null,
                    'parent_id' => $parentId,
                    'permission_name' => 'service-list',
                    'sorting' => 1,
                    'status' => 'Active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'name' => 'Service Add',
                    'icon' => 'plus-circle',
                    'route' => 'admin.service.create',
                    'description' => null,
                    'parent_id' => $parentId,
                    'permission_name' => 'service-add',
                    'sorting' => 2,
                    'status' => 'Active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Optional: revert
    }
};
