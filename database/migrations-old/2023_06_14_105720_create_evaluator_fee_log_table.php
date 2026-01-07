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
        Schema::create('evaluator_fee_log', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('evaluator_fee_id');
            $table->enum('status', ['Unpaid', 'DepositRequest', 'DifficultyPaying', 'PaidAndReceipt'])->nullable()->default('Unpaid');
            $table->timestamp('date')->nullable();
            $table->string('description', 500)->nullable();
            $table->string('link', 500)->nullable();
            $table->integer('creator_id')->nullable();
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
        Schema::dropIfExists('evaluator_fee_log');
    }
};
