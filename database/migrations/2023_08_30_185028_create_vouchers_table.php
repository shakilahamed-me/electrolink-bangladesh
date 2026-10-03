<?php

use Carbon\Carbon;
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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            // $table->integer('app_id')->default(1);
            $table->string('name')->nullable();
            $table->string('voucher_code')->nullable();
            $table->integer('can_be_used')->default(1);
            $table->integer('available')->default(1);
            $table->tinyInteger('available_for')->default(0)->comment('0=Customer,1=Staff,2=Both');
            $table->tinyInteger('is_price_required')->default(0)->comment('0=No,1=Yes');
            $table->integer('price_required')->default(0)->comment('Price Required To Get Voucher Discount');
            $table->tinyInteger('is_discount_in_percent')->default(0)->comment('0=No,1=Yes');
            $table->integer('discount_amount')->default(0)->comment('Discount Amount');
            $table->dateTime('start_at')->default(Carbon::today());
            $table->dateTime('end_at')->default(Carbon::today());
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
        Schema::dropIfExists('vouchers');
    }
};
