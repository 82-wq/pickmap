<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEducationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned(); // Primary key
            $table->foreignId('user_id')->unsigned(); // User ID - assuming it references a user
            $table->enum('type', \App\Constants\EducationConstant::CERTIFICATES)->nullable(); // Type of education
            $table->string('name', 255)->nullable(); // Name of the institution (nullable)
            $table->tinyInteger('university_section')->nullable(); // University section (nullable)
            $table->foreignId('country_id')->unsigned()->nullable(); // Country ID (nullable)
            $table->foreignId('state_id')->unsigned()->nullable(); // State ID (nullable)
            $table->foreignId('city_id')->unsigned()->nullable(); // City ID (nullable)
            $table->timestamp('from_date')->nullable(); // Start date (nullable)
            $table->timestamp('to_date')->nullable(); // End date (nullable)
            $table->tinyInteger('is_until_now')->nullable(); // Indicates if currently studying (nullable)
            $table->string('address', 500)->nullable(); // Address of the institution (nullable)
            $table->float('average')->nullable(); // Average score (nullable)
            $table->string('field', 255)->nullable(); // Study field (nullable)
            $table->string('campus_name', 127)->nullable(); // Campus name (nullable)
            $table->enum('degree_type', \App\Constants\EducationConstant::DEGREE_TYPES)->nullable(); // Degree type (nullable)
            $table->enum('status', \App\Constants\EducationConstant::STATUES); // Status of the record
            $table->string('reject_note', 1024)->nullable(); // Reason for rejection (nullable)
            $table->timestamps(); // Creates created_at and updated_at columns
            $table->softDeletes(); // For soft delete - creates a deleted_at column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('educations');
    }
}
