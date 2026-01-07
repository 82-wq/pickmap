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
        Schema::create('installment_log', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('installment_id');
            $table->enum('status', ['Unpaid', 'AskingForPayment', 'Pending', 'DifficultyPaying', 'PaidAndReceipt', 'InvoiceAndReceipt', 'BorrowAndReceipt', 'PaidThirdParty']);
            $table->timestamp('date')->nullable();
            $table->string('description', 500)->nullable();
            $table->string('link', 500)->nullable();
            $table->integer('creator_id')->nullable();
            $table->timestamps();
            $table->timestamp('done_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installment_log');
    }
};
