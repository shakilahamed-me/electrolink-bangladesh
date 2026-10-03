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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('description',2000)->nullable();
            $table->string('banner')->nullable();
            $table->string('target_url')->nullable();
            $table->enum('url_type',['_blank','_self','_parent','_top'])->default('_self')->nullable();
            $table->integer('sorting')->default(1);
            $table->enum('banner_type',['Small','Medium','Large','Normal'])->default('Normal');
            $table->enum('status',['Active','Inactive','Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('banners');
    }
};
