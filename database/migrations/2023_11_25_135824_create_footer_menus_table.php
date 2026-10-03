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
        Schema::create('footer_menus', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('target_url',500)->nullable();
            // $table->string('image',1000)->nullable();
            // $table->string('meta_title',500)->nullable();
            // $table->string('meta_keywords',500)->nullable();
            // $table->string('meta_description',1000)->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->enum('type',['Main','Sub'])->default('Main');
            $table->integer('sorting')->default(1)->nullable();
            $table->enum('status',['Active','Inactive','Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes(); 
            $table->foreign('parent_id')->references('id')->on('footer_menus')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('footer_menus');
    }
};
