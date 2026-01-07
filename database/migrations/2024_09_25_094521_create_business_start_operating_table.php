<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessStartOperatingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_start_operating', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_information_id')->references('id')->on('business_information')->onDelete('cascade');
            $table->date('business_start_operating')->nullable();
            $table->date('first_sale_date')->nullable();
            $table->date('proposed_starting_date_of_the_first_year')->nullable();
            $table->string('company_name',191)->nullable();
            $table->string('business_activity',1000)->nullable();
            $table->string('description',1000)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('business_start_operating');
    }
}
