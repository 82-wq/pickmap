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
        Schema::create('evaluator_fee', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('audit_agent_id');
            $table->integer('apply_id');
            $table->bigInteger('user_id');
            $table->integer('visa_id');
            $table->enum('payment_type', ['Hourly', 'Fixed']);
            $table->enum('payer_type', ['Visapick', 'Client']);
            $table->enum('unit', ['Dollar', 'Rial'])->default('Dollar');
            $table->integer('price')->default(0);
            $table->integer('hourly_price')->default(0);
            $table->string('description', 5000);
            $table->string('payment_step', 50)->nullable();
            $table->integer('work_time_minutes')->nullable()->default(0);
            $table->enum('status', ['Unpaid', 'DepositRequest', 'DifficultyPaying', 'PaidAndReceipt']);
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
        Schema::dropIfExists('evaluator_fee');
    }
};
