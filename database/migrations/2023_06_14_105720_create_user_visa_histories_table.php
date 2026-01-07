<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserVisaHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_visa_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id');
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->boolean('is_rejected');
            $table->string('visa_type')->nullable();
            $table->timestamp('get_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('enter_country_at')->nullable();
            $table->timestamp('exit_country_at')->nullable();
            $table->string('families', 255)->nullable();
            $table->string('travel_reason', 500)->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->string('reject_reason', 500)->nullable();
            $table->boolean('has_assessment')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_visa_histories');
    }
};
