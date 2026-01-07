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
        Schema::create('reservations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('apply_id')->nullable();
            $table->unsignedBigInteger('user_id')->index('reservations_user_id_foreign');
            $table->unsignedInteger('visa_id')->index('reservations_visa_id_foreign');
            $table->unsignedInteger('service_id')->index('reservations_service_id_foreign');
            $table->enum('unit', ['Minutes', 'Hour', 'Session', 'Service']);
            $table->integer('max_amount');
            $table->integer('original_price')->nullable();
            $table->integer('discount_percent')->nullable();
            $table->integer('price_paid')->nullable();
            $table->timestamp('maximum_usage_time')->nullable();
            $table->enum('type', ['5X', 'FileNote'])->default('5X');
            $table->string('description', 500)->nullable();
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
        Schema::dropIfExists('reservations');
    }
};
