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
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('tagline')->nullable();
            $table->string('description',1000)->nullable();
            $table->string('slider',1000)->nullable();
             $table->string('button_url',1000)->nullable();
            $table->string('button_text',100)->nullable();
            $table->string('button_url2',1000)->nullable();
            $table->string('button_text2',100)->nullable();
            $table->enum('url_type',['_blank','_self','_parent','_top'])->default('_self')->nullable();
            $table->enum('slider_type',['Small','Medium','Large','Normal'])->default('Normal');
            $table->integer('sorting')->default(1);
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
        Schema::dropIfExists('sliders');
    }
};
