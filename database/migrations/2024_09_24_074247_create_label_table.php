<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labels', function (Blueprint $table) {
            // Column Definitions
            $table->id();  // Creates an auto-incrementing primary key
            // Columns with specifications
            $table->foreignId('visa_id'); // NOT NULL
            $table->string('name', 255); // NOT NULL
            $table->string('en_name', 255)->nullable(); // Nullable English name
            $table->string('bg_color', 20)->default('#000000'); // NOT NULL, default to black
            $table->string('text_color', 20)->nullable()->default('#000000'); // Nullable, default to black
            $table->integer('position')->default(0); // NOT NULL, default to 0
            $table->integer('parent_id')->nullable()->default(0); // Nullable, default to 0
            $table->integer('step_duration')->nullable()->default(0); // Nullable, default to 0
            $table->tinyInteger('show_for_client')->nullable()->default(1); // Nullable, default to 1
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('labels');
    }
}
