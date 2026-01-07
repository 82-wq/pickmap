<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_information', function (Blueprint $table) {
            $table->id();
           $table->foreignId('business_information_id')->references('id')->on('business_information')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->integer('abn')->nullable();
            $table->date('registration_date')->nullable();
            $table->integer('number_of_shares')->nullable();
            $table->string('business_activity',5000)->nullable();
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
        Schema::dropIfExists('company_information');
    }
}
