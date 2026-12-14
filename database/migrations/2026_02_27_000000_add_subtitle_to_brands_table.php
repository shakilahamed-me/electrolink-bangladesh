<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('brands', 'subtitle')) {
            Schema::table('brands', function (Blueprint $table) {
                $table->string('subtitle')->nullable()->after('name');
            });
        }
    }

    public function down()
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('subtitle');
        });
    }
};
