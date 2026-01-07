<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssessmentWorkExperienceScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_assessment_work_experience_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_assessment_id')->references('id')->on('apply_assessments')->onDelete('cascade');
            $table->string('job_line')->nullable();
            $table->date('start_work_experience_date')->nullable();
            $table->date('end_work_experience_date')->nullable();
            $table->enum('country',\App\Constants\ApplyAssessmentConstant::AssessmentWorkExperienceScoreCountryKey)->nullable();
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
        Schema::dropIfExists('apply_assessment_work_experience_scores');
    }
}
