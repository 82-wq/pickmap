<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyInformationShareholdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_information_shareholders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_information_id')->references('id')->on('company_information')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->tinyInteger('director')->default(0)->nullable();
            $table->tinyInteger('spouse')->default(0)->nullable();
            $table->tinyInteger('third_party')->default(0)->nullable();
            $table->integer('number_of_share')->nullable();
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
        Schema::dropIfExists('company_information_shareholders');
    }
}
