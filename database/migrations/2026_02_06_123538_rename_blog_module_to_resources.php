<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('modules')->where('name', 'Blog List')->update(['name' => 'Resource List', 'status' => 'Active']);
        DB::table('modules')->where('name', 'Blog Add')->update(['name' => 'Resource Add', 'status' => 'Active']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('modules')->where('name', 'Resource List')->update(['name' => 'Blog List']);
        DB::table('modules')->where('name', 'Resource Add')->update(['name' => 'Blog Add']);
    }
};
