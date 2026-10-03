<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('product_ratings', function (Blueprint $table) {
            $table->string('reviewer_name', 255)->nullable()->after('customer_id');
        });

        DB::statement('ALTER TABLE product_ratings MODIFY COLUMN customer_id BIGINT UNSIGNED NULL');
    }

    public function down()
    {
        Schema::table('product_ratings', function (Blueprint $table) {
            $table->dropColumn('reviewer_name');
        });
    }
};
