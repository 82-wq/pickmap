<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCriticsAndSuggestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('critics_and_suggestions', function (Blueprint $table) {
            // Column Definitions
            $table->id(); // Creates an auto-incrementing primary key

            // Other columns
            $table->unsignedInteger('user_id'); // User ID, unsigned integer, not nullable
            $table->text('content')->nullable(); // Content of the feedback, nullable
            $table->tinyInteger('status')->default(0); // Status of the feedback, default to 0 (e.g., inactive)
            $table->integer('apply_id')->nullable(); // Application ID, nullable
            $table->integer('operator_id')->nullable(); // Operator ID, nullable
            $table->enum('type', ['positive', 'negative', 'neutral'])->nullable(); // Feedback type, nullable

            // Timestamps
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP')); // Created at timestamp
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')); // Updated at timestamp
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('critics_and_suggestions');
    }
}
