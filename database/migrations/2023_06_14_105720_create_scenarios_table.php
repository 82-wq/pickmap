<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scenarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->tinyInteger('age')->nullable();
            $table->tinyInteger('single')->nullable();
            $table->tinyInteger('education')->nullable();
            $table->tinyInteger('language_certificate')->nullable();
            $table->tinyInteger('work_experience')->nullable();
            $table->tinyInteger('naati')->nullable();
            $table->tinyInteger('partner')->nullable();
            $table->tinyInteger('is_partner_has_assessment')->nullable();
            $table->string('final_work_experience_code', 20)->nullable();
            $table->string('appraiser_organization', 20)->nullable();
            $table->string('course_title', 20)->nullable();
            $table->text('description')->nullable();
            $table->text('reference_number')->nullable();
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
        Schema::dropIfExists('scenarios');
    }
};
