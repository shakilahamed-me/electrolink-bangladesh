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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->unsignedBigInteger('normal_category_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('name',500)->nullable();
            $table->string('slug',500)->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('catalog')->nullable();
            $table->string('manual')->nullable();
            $table->string('meta_title',1000)->nullable();
            $table->string('meta_key',1000)->nullable();
            $table->string('meta_description',2000)->nullable();
            $table->text('short_description')->nullable();
            $table->tinyInteger('has_discount')->default(0);
            $table->decimal('discount')->default(0.00);
            $table->dateTime('discount_start_at')->nullable();
            $table->dateTime('discount_end_at')->nullable();
            $table->tinyInteger('has_size_variety')->default(0)->comment('1=Yes,0=No');
            $table->tinyInteger('has_color_variety')->default(0)->comment('1=Yes,0=No');
            $table->tinyInteger('is_special')->default(0);
            $table->integer('sorting')->default(1);
            $table->enum('status',['Active','Inactive','Deleted'])->default('Active');
            $table->integer('total_view')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('sub_category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('normal_category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
