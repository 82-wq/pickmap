<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ApplyLabelChanges extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_label_changes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('operator_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('apply_id');
            $table->unsignedBigInteger('visa_id');
            $table->unsignedBigInteger('label_id');
            $table->timestamps();

            $table->foreign('operator_id')->references('id')->on('users');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('apply_id')->references('id')->on('applies');
            $table->foreign('visa_id')->references('id')->on('visas');
            $table->foreign('label_id')->references('id')->on('labels');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_label_changes');
    }
}
