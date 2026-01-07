<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ActivityLogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activity_log', function (Blueprint $table) {
            // Primary Key
            $table->id(); // Auto-incrementing `bigint` primary key

            // Columns
            $table->string('log_name', 191)->nullable()->index(); // Index on log_name
            $table->string('description', 50); // Non-nullable column
            $table->string('subject_type', 191)->nullable()->index(); // Index on subject_type
            $table->unsignedBigInteger('subject_id')->nullable()->index(); // Index on subject_id
            $table->string('causer_type', 191)->nullable()->index(); // Index on causer_type
            $table->unsignedBigInteger('causer_id')->nullable()->index(); // Index on causer_id
            $table->text('properties')->nullable(); // Text column
            $table->timestamp('created_at')->nullable(); // Created at timestamp
            $table->timestamp('updated_at')->nullable(); // Updated at timestamp
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activity_log'); // Drop the table when roll
    }
}
