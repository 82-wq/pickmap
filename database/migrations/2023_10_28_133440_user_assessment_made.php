<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UserAssessmentMade extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_assessments_made', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->enum('assessment_result',['Negative', 'Positive'])->nullable();
            $table->string('final_course_code')->nullable();
            $table->date('date_received')->nullable();
            $table->string('description')->nullable();
            $table->string('reference_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return voiduser_assessments_made
     */
    public function down()
    {
        Schema::dropIfExists('user_assessments_made');
    }
}
