<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FinalWorkExpericeArchive extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_experiences_archive', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unsigned();
            $table->foreignId('work_experiences_id')->nullable();
            $table->string('archive_name')->nullable();
            $table->string('title')->nullable();
            $table->string('code')->nullable();
            $table->string('code_description')->nullable();
            $table->string('used_for')->nullable();
            $table->string('company')->nullable();
            $table->boolean('has_insurance')->nullable();
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->string('address')->nullable();
            $table->timestamp('from_date')->nullable();
            $table->timestamp('to_date')->nullable();
            $table->boolean('is_until_now')->nullable();
            $table->string('description')->nullable();
            $table->enum('type', ['full_time', 'part_time'])->nullable();
            $table->integer('hours')->nullable();
            $table->text('user_draft')->nullable();
            $table->enum('user_draft_status', ['pending', 'accepted', 'ejected'])->nullable();
            $table->text('user_draft_reject_note')->nullable();
            $table->enum('status', ['pending', 'accepted', 'ejected'])->nullable();
            $table->string('reject_note')->nullable();
            $table->boolean('is_scenario')->nullable();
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
        Schema::dropIfExists('work_experiences_archive');
    }
}
