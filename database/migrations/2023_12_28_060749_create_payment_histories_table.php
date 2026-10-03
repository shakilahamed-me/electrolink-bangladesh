<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reference_id')->nullable()->comment('belongs to payment of');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->datetime('payment_date')->nullable();
            $table->string('transaction_no', 100)->nullable();
            $table->string('payment_id', 100)->nullable();
            $table->string('note',2000)->nullable();
            $table->decimal('credit', 12, 2)->nullable()->default(0.00);
            $table->decimal('debit', 12, 2)->nullable()->default(0.00);
            $table->string('attach_file')->nullable();
            $table->enum('payment_of',['Admin','Seller','Customer','Order'])->nullable();
            $table->enum('status', ['Active', 'Inactive', 'Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_histories');
    }
};
