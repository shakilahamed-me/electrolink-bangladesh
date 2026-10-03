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
    public function up(): void
    {
        Schema::create('home_about_contents', function (Blueprint $table) {
            $table->id();
            $table->string('sub_title')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_link')->nullable();
            
            // Feature 1
            $table->string('feature_1_title')->nullable();
            $table->string('feature_1_icon')->nullable();
            
            // Feature 2
            $table->string('feature_2_title')->nullable();
            $table->string('feature_2_icon')->nullable();
            
            // Feature 3
            $table->string('feature_3_title')->nullable();
            $table->string('feature_3_icon')->nullable();
            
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
        Schema::dropIfExists('home_about_contents');
    }
};
