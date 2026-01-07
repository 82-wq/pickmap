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
        Schema::create('work_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index('user_id');
            $table->foreignId('apply_id')->index('apply_id');
            $table->foreignId('visa_id')->index('visa_id');
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->string('title', 255)->nullable();
            $table->string('code', 20)->nullable();
            $table->string('code_description', 1024)->nullable();
            $table->string('used_for', 128)->nullable();
            $table->string('company', 255)->nullable();
            $table->boolean('has_insurance')->nullable();
            $table->string('address', 500)->nullable();
            $table->timestamp('from_date')->nullable();
            $table->timestamp('to_date')->nullable();
            $table->boolean('is_until_now')->nullable();
            $table->string('description', 1024)->nullable();
            $table->enum('type', ['full_time', 'part_time'])->nullable();
            $table->integer('hours')->nullable();
            $table->text('user_draft')->nullable();
            $table->enum('user_draft_status', ['pending', 'accepted', 'rejected'])->nullable();
            $table->text('user_draft_reject_note')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected']);
            $table->string('reject_note', 1024)->nullable();
            $table->tinyInteger('is_scenario')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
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
        Schema::dropIfExists('work_experiences');
    }
};
