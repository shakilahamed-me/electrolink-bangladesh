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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->integer('old_id')->nullable();
            $table->string('name')->nullable();
            $table->string('slug',500)->nullable();
            $table->string('image',1000)->nullable();
            $table->string('meta_title',500)->nullable();
            $table->string('meta_keywords',500)->nullable();
            $table->string('meta_description',1000)->nullable();
            $table->string('tagline',500)->nullable();
            $table->text('description',1000)->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->enum('type',['Main','Sub','Child'])->default('Main');
            $table->integer('sorting')->default(1);
            $table->enum('status',['Active','Inactive','Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
