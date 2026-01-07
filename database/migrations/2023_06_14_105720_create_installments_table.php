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
        Schema::create('installments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('apply_id')->nullable()->index('apply_id');
            $table->unsignedBigInteger('user_id')->index('installments_user_id_foreign');
            $table->integer('visa_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->string('title', 255)->nullable();
            $table->enum('unit', ['Dollar', 'Rial'])->default('Dollar');
            $table->integer('price');
            $table->string('description', 5000)->nullable();
            $table->integer('gst_percentage')->default(0);
            $table->string('payment_step', 500)->nullable();
            $table->string('invoice_step', 500)->nullable();
            $table->enum('status', ['Unpaid', 'AskingForPayment', 'Pending', 'DifficultyPaying', 'PaidAndReceipt', 'InvoiceAndReceipt', 'BorrowAndReceipt', 'PaidThirdParty'])->default('Unpaid')->index('status');
            $table->string('label', 100)->nullable();
            $table->timestamp('reminder_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installments');
    }
};
