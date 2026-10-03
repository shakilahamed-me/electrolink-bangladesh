<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Find Web Content module
        $webContent = DB::table('modules')->where('name', 'Web Content')->first();
        
        if ($webContent) {
            // Deactivate duplicate FAQ items under Web Content
            DB::table('modules')
                ->where('parent_id', $webContent->id)
                ->whereIn('name', ['FAQ List', 'FAQ Create'])
                ->update(['status' => 'Inactive', 'deleted_at' => now()]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Find Web Content module
        $webContent = DB::table('modules')->where('name', 'Web Content')->first();
        
        if ($webContent) {
            DB::table('modules')
                ->where('parent_id', $webContent->id)
                ->whereIn('name', ['FAQ List', 'FAQ Create'])
                ->update(['status' => 'Active', 'deleted_at' => null]);
        }
    }
};
