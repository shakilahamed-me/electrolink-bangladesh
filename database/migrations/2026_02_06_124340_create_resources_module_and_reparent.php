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
        // 1. Create the new parent module 'Resources'
        $parentId = DB::table('modules')->insertGetId([
            'name' => 'Resources',
            'icon' => 'book-open', // Suitable icon
            'route' => null,
            'description' => null,
            'parent_id' => null, // Top level
            'permission_name' => 'resources',
            'sorting' => 1, // You might want to adjust logic for sorting
            'status' => 'Active',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 2. Reparent 'Resource List' and 'Resource Add' to this new parent
        DB::table('modules')->whereIn('name', ['Resource List', 'Resource Add'])->update(['parent_id' => $parentId]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // 1. Find the created parent
        $parent = DB::table('modules')->where('name', 'Resources')->first();

        if ($parent) {
             // 2. Move children back to 'WebSite' (id 22 based on seed) or just null if verified?
             // Seeder has them at 22. Let's look up WebSite ID dynamically to be safe
             $website = DB::table('modules')->where('name', 'WebSite')->first();
             $websiteId = $website ? $website->id : 22;

             DB::table('modules')->where('parent_id', $parent->id)->update(['parent_id' => $websiteId]);

             // 3. Delete the parent
             DB::table('modules')->where('id', $parent->id)->delete();
        }
    }
};
