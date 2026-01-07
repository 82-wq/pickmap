<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionFollowUpCommissionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admission_follow_up_commission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id');
            $table->string('commission_number')->comment('شماره کمیسیون')->nullable();
            $table->string('send_receipt_by')->collation('utf8mb4_general_ci')->comment('ارسال رسید توسط')->nullable();
            $table->integer('price')->comment('مبلغ')->nullable();
            $table->date('date')->comment('تاریخ')->nullable();
            $table->string('transaction_number')->comment('شماره تراکنش')->nullable();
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
        Schema::dropIfExists('admission_follow_up_commission');
    }
}
