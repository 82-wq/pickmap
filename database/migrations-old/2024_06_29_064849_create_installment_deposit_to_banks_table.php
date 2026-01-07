<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallmentDepositToBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('installment_deposit_to_banks', function (Blueprint $table) {

            $table->id();
            $table->foreignId('installment_id')->references('id')->on('installments')->onDelete('cascade');
            $table->foreignId('bank_account_id')->references('id')->on('bank_accounts')->onDelete('cascade');
            $table->string('date_of_deposit_jalali')->nullable()->comment('تاریخ واریز شمسی');
            $table->date('date_of_deposit')->nullable()->comment('تاریخ واریز میلادی');
            $table->integer('amount')->nullable()->comment('مبلغ واریز شده');
            $table->enum('unit',['RIAL','AUD','USD'])->default('RIAL')->nullable();
            $table->string('description',1500)->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'))->nullable();
            $table->timestamp('update_at')->default(DB::raw('CURRENT_TIMESTAMP'))->nullable();

        });
        DB::statement("ALTER TABLE installment_deposit_to_banks CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('installment_deposit_to_banks');
    }
}
