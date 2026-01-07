<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserChangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_changes', function (Blueprint $table) {
            // Column Definitions
            $table->bigIncrements('id')->unsigned(); // Primary key, auto-incrementing

            // Other columns
            $table->foreignId('user_id'); // User ID, NOT NULL
            $table->enum('type', ['first_name', 'last_name', 'birth_date']); // Enum type for change type, NOT NULL
            $table->string('old', 127)->nullable(); // Old value, nullable
            $table->string('new', 127)->nullable(); // New value, nullable
            $table->string('description', 1024)->nullable(); // Description of change, nullable
            $table->timestamp('change_at')->nullable(); // When the change was made, nullable
            $table->timestamp('created_at')->default(now()); // Creation timestamp, NOT NULL
            $table->timestamp('updated_at')->nullable(); // Updated timestamp, nullable
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_changes');
    }
}
