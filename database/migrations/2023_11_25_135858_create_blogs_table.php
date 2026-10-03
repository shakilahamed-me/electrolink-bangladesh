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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('slug',500)->nullable();
            $table->string('segment')->nullable();
            $table->string('image',1000)->nullable();
            $table->string('meta_title',500)->nullable();
            $table->string('meta_keywords',500)->nullable();
            $table->string('meta_description',1000)->nullable();
            $table->integer('sorting')->default(1);
            $table->enum('type',['Blog', 'Projects', 'Content'])->default('Content');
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
        Schema::dropIfExists('blogs');
    }
};
