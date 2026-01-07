<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstitutesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('institutes', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Foreign Keys
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('city_id')->nullable();
            // Author and Timestamps
            $table->foreignId('create_user_id')->nullable();
            // Contact Person Fields
            $table->string('contact_person_firstname')->nullable();
            $table->string('contact_person_lastname')->nullable();
            $table->string('contact_person_email', 512)->nullable();
            $table->string('contact_person_phone', 25)->nullable();

            // Main Fields
            $table->text('name')->nullable();
            $table->text('code')->nullable();
            $table->double('latitude')->nullable();
            $table->text('longitude')->nullable(); // You might want to change this to double or decimal
            $table->text('type')->nullable();
            $table->text('site_address')->nullable();
            $table->text('world_rank')->nullable();
            $table->text('country_rank')->nullable();
            $table->text('iran_rank')->nullable();
            $table->text('rank_link')->nullable();
            $table->text('campuses')->nullable();
            $table->text('facility')->nullable();
            $table->text('bachelor_average_tuition_description')->nullable();
            $table->text('master_average_tuition')->nullable();
            $table->text('master_average_tuition_description')->nullable();
            $table->text('number_of_students')->nullable();
            $table->text('number_of_int_students')->nullable();
            $table->text('founded')->nullable();
            $table->text('description')->nullable();


            $table->timestamps(); // This adds created_at and updated_at columns
            $table->softDeletes(); // This adds deleted_at column

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('institutes');
    }
}
