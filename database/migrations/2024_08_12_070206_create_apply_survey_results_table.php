<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplySurveyResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_survey_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_survey_id')->references('id')->on('apply_surveys')->onDelete('cascade');
            $table->foreignId('survey_question_id')->references('id')->on('survey_questions')->onDelete('cascade');
            //if checkbox have survey_question_items.id else NULL
            $table->integer('survey_question_item_id')->nullable()->references('id')->on('survey_question_items')->onDelete('cascade');
            //if type input
            $table->string('question_value')->nullable();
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
        Schema::dropIfExists('apply_survey_results');
    }
}
