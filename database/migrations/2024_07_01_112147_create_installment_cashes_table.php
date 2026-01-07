<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallmentCashesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('installment_cashes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('installment_id')->references('id')->on('installments')->onDelete('cascade');
//            $table->foreignId('bank_account_id')->references('id')->on('bank_accounts')->onDelete('cascade');
            $table->foreignId('recipient_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('receive_jalali_date')->nullable()->comment('تاریخ دریافت شمسی');
            $table->date('receive_miladi_date')->nullable()->comment('تاریخ دریافت میلادی');
            $table->enum('amount_unit_receive',['RIAL','AUD','USD'])->nullable()->comment('نوع پول دریافتی');
            $table->integer('amount_dollar')->nullable()->comment('مبلغ دلاری دریافت شده');
            $table->integer('amount_dollar_aud')->nullable()->comment('مبلغ معادل دلار استرالیا');
            $table->integer('amount_rial')->nullable()->comment('مبلغ ریالی دریافت شده');
            $table->string('description',1000)->nullable()->comment('توضیحات');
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
        Schema::dropIfExists('installment_cashes');
    }
}
