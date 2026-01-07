<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallmentBankChequesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('installment_bank_cheques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('installment_id')->references('id')->on('installments')->onDelete('cascade');
            $table->foreignId('bank_account_id')->references('id')->on('bank_accounts')->onDelete('cascade');
            $table->string('cheque_number',50)->nullable()->comment('شماره چک');
            $table->string('due_date')->nullable()->comment('تاریخ سررسید چک');
            $table->string('receive_date')->nullable()->comment('تاریخ دریافت چک');
            $table->string('receipt_date')->nullable()->comment('تاریخ وصول چک');
            $table->integer('amount')->nullable()->comment('مبلغ چک');
            $table->string('description',1000)->nullable()->comment('توضیحات');
            $table->timestamps();
        });
        DB::statement("ALTER TABLE installment_bank_cheques CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installment_bank_cheques');
    }
}
