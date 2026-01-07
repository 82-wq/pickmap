<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplySurveysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('apply_id')->references('id')->on('applies')->onDelete('cascade');
            $table->foreignId('visa_id')->references('id')->on('visas')->onDelete('cascade');

            $table->foreignId('survey_id')->references('id')->on('survey')->onDelete('cascade');
            $table->foreignId('label_id')->references('id')->on('labels')->onDelete('cascade');
            $table->foreignId('operator_id')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('apply_suerveys');
    }
}
