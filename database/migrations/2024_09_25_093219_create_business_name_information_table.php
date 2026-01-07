<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessNameInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_name_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_information_id')->references('id')->on('business_information')->onDelete('cascade');
            $table->string('name',191)->nullable();
            $table->tinyInteger('have_registration_name')->default(0)->nullable();
            $table->date('registration_date')->nullable();
            $table->string('company_name',191)->nullable();
            $table->string('principal_place_of_business',191)->nullable();
            $table->string('business_activity',1000)->nullable();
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
        Schema::dropIfExists('business_name_information');
    }
}
