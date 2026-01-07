<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visas', function (Blueprint $table) {
            // Column Definitions
            $table->id();  // Creates an auto-incrementing UNSIGNED BIGINT (primary key)

            // Enum type with nullable
            $table->enum('type', ['Before 1 July 2021', 'After 1 July 2021'])->nullable();

            // Variable-length strings
            $table->string('short_name', 20)->nullable();
            $table->string('name', 191)->default('');  // NOT NULL
            $table->string('en_name', 190)->default('');  // NOT NULL
            $table->string('image', 512)->default('');  // NOT NULL
            $table->string('description', 1000)->nullable();

            // Enum type for status with a default value
            $table->enum('status', ['active', 'inactive'])->default('active');  // NOT NULL, default 'active'

            // Tiny integer for boolean-like values
            $table->tinyInteger('is_show_text')->default(1); // NOT NULL, default 1

            // Timestamps for created and updated
            $table->timestamps(); // This will create 'created_at' and 'updated_at' fields

            // Soft delete timestamp
            $table->softDeletes(); // This will create 'deleted_at' field for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visas');
    }
}
