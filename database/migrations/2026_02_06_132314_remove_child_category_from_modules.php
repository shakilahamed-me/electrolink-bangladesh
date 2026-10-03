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
        // Define parents (Products, Industries, Solutions)
        $modules = ['Products', 'Industries', 'Solutions'];
        
        foreach ($modules as $moduleName) {
            $parentModule = DB::table('modules')->where('name', $moduleName)->first();
            
            if ($parentModule) {
                // Deactivate Child Category menu
                DB::table('modules')
                    ->where('parent_id', $parentModule->id)
                    ->where('name', 'Child Category')
                    ->update(['status' => 'Inactive', 'deleted_at' => now()]);
            }
        }
        
        // Also remove Child Category from FAQ forms (handled in views/code)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $modules = ['Products', 'Industries', 'Solutions'];
        
        foreach ($modules as $moduleName) {
            $parentModule = DB::table('modules')->where('name', $moduleName)->first();
            
            if ($parentModule) {
                DB::table('modules')
                    ->where('parent_id', $parentModule->id)
                    ->where('name', 'Child Category')
                    ->update(['status' => 'Active', 'deleted_at' => null]);
            }
        }
    }
};
