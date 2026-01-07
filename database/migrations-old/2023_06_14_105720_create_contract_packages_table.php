<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_packages', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('visa_id')->nullable();
            $table->string('fa_name', 100)->nullable();
            $table->string('en_name', 100)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('fivex_credit_amount')->nullable();
            $table->string('packages_image', 100)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_packages');
    }
};
