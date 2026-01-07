<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OldActionStudentVisa extends Migration
{
    public function up()
    {
        Schema::create('old_action_student_visa', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->integer('user_id')->nullable();
            $table->integer('apply_id')->nullable();
            $table->integer('visa_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('institute', 191)->nullable();
            $table->string('course', 191)->nullable();
            $table->date('date')->nullable();
            $table->string('description', 191)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('old_action_student_visa');
    }
}
