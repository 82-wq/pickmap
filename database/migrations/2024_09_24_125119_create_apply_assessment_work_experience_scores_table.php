<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyAssessmentWorkExperienceScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_assessment_work_experience_scores', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->foreignId('apply_assessment_id')->unsigned(); // Index type
            $table->string('job_line', 191)->nullable(); // Job line
            $table->date('start_work_experience_date')->nullable(); // Start date of work experience
            $table->date('end_work_experience_date')->nullable(); // End date of work experience
            $table->enum('country', ['Australia', 'Overseas'])->nullable(); // Country enum
            $table->timestamps(); // Creates created_at and updated_at timestamps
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
