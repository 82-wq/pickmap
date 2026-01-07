<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDependentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dependents', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned(); // Primary key auto-incremented
            $table->foreignId('user_id')->unsigned(); // User ID foreign key
            $table->enum('relative', ['father', 'mother', 'sister', 'brother', 'other']); // Enum for relationship
            $table->string('first_name', 50); // First name
            $table->string('last_name', 50); // Last name
            $table->string('passport_number', 256)->nullable(); // Passport number (nullable)
            $table->tinyInteger('is_alive')->default(1); // Is alive flag, default is 1
            $table->dateTime('date_of_birth')->nullable(); // Date of birth (nullable)
            $table->dateTime('date_of_death')->nullable(); // Date of death (nullable)
            $table->foreignId('country_of_birth')->nullable(); // Country of birth (nullable)
            $table->foreignId('state_of_birth')->nullable(); // State of birth (nullable)
            $table->foreignId('city_of_birth')->nullable(); // City of birth (nullable)
            $table->foreignId('country_of_residence')->nullable(); // Country of residence (nullable)
            $table->foreignId('state_of_residence')->nullable(); // State of residence (nullable)
            $table->foreignId('city_of_residence')->nullable(); // City of residence (nullable)
            $table->string('residence_address', 1024)->nullable(); // Residence address (nullable)
            $table->string('phone_number', 12)->nullable(); // Phone number (nullable)
            $table->string('email', 512)->nullable(); // Email (nullable)
            $table->timestamps(); // Creates created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dependents');
    }
}
