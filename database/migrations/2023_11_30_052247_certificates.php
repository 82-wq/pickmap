<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Certificates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('visa_id')->nullable();
            $table->string('title', 250)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('company_name')->nullable();
            $table->string('link')->nullable();
            $table->string('description')->nullable();
            $table->enum('communication',\App\Constants\CertificateConstant::communications)->default(\App\Constants\CertificateConstant::communication_not_relevent)->nullable();
            $table->enum('status',\App\Constants\CertificateConstant::Status)->default(\App\Constants\CertificateConstant::status_pending)->nullable();
            $table->dateTime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'))->nullable();
            $table->dateTime('updated_at')->default(DB::raw('CURRENT_TIMESTAMP'))->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('certificates');
    }
}
