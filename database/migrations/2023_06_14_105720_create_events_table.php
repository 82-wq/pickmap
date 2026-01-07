<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id_created')->nullable()->comment('users.id created');
            $table->foreignId('visa_id')->nullable()->comment('visa id ');
            $table->foreignId('label_id')->nullable()->comment('label id');
            $table->tinyInteger('is_for_visa')->default(0)->comment('if only for visa == 1 else == 0');
            $table->tinyInteger('is_active')->default(0)->comment('check event is active or not');
            $table->string('name', 255)->nullable()->comment('the name of event');
            $table->text('description')->nullable()->comment('details of event | description');
            $table->date('start_date')->nullable()->comment('start date event');
            $table->string('start_date_jalali')->nullable()->comment('start date event jalali');
             $table->date('end_date')->nullable()->comment('end date event');
            $table->string('end_date_jalali')->nullable()->comment('end date event jalali');
            $table->string('day', 50)->nullable()->comment('days comment like monday to friday ...');
            $table->time('start_time_ir')->nullable()->comment('IR start time');
            $table->time('end_time_ir')->nullable()->comment('IR End time');
            $table->time('start_time_aud')->nullable()->comment('AUD start time');
            $table->time('end_time_aud')->nullable()->comment('AUD End time');
            $table->string('link', 1000)->nullable()->comment('event link or meet link or ...');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('events');
    }
};
