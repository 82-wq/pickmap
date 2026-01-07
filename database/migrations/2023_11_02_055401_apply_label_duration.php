<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ApplyLabelDuration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_label_durations', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->bigInteger('operator_id');
            $table->bigInteger('label_id');
            $table->bigInteger('apply_id');
            $table->date('end_date')->nullable();
            $table->integer('extends_date')->nullable();
            $table->date('final_end_date')->nullable();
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
        Schema::dropIfExists('apply_label_durations');
    }
}
