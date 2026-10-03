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
        Schema::table('brands', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('name');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_id')->nullable()->after('sub_category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('subtitle');
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn('brand_id');
        });
    }
};
