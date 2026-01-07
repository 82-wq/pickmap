<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyLabelDurationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_label_durations', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->foreignId('operator_id')->unsigned();
            $table->foreignId('label_id')->unsigned();
            $table->foreignId('apply_id')->unsigned();
            $table->integer('step_duration_by_apply')->nullable()->default(0);
            $table->date('end_date')->nullable();
            $table->integer('extends_date')->nullable()->default(0);
            $table->date('final_end_date')->nullable();
            $table->string('who_request_extra_date')->nullable();
            $table->string('reason')->nullable();
            $table->string('description')->nullable();
            $table->date('exit_date')->nullable();
            $table->tinyInteger('is_active')->nullable()->default(0);
            $table->timestamps(0); // This will add `created_at` and `updated_at` columns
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
