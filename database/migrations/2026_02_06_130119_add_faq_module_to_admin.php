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
        $faqModule = DB::table('modules')->where('name', 'Faq')->first();

        if ($faqModule) {
            DB::table('modules')->where('id', $faqModule->id)->update(['status' => 'Active', 'deleted_at' => null]);
            DB::table('modules')->where('parent_id', $faqModule->id)->update(['status' => 'Active', 'deleted_at' => null]);
        } else {
            $parentId = DB::table('modules')->insertGetId([
                'name' => 'Faq',
                'icon' => 'help-circle',
                'route' => null,
                'description' => null,
                'parent_id' => null,
                'permission_name' => 'faq',
                'sorting' => 10,
                'status' => 'Active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            DB::table('modules')->insert([
                [
                    'name' => 'Faq List',
                    'icon' => 'list',
                    'route' => 'admin.faq.index',
                    'description' => null,
                    'parent_id' => $parentId,
                    'permission_name' => 'faq-list',
                    'sorting' => 1,
                    'status' => 'Active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'name' => 'Faq Add',
                    'icon' => 'plus-circle',
                    'route' => 'admin.faq.create',
                    'description' => null,
                    'parent_id' => $parentId,
                    'permission_name' => 'faq-add',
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
        // Revert logic if needed, usually we don't delete data on down for modules to preserve ID integrity if possible, or just soft delete.
    }
};
