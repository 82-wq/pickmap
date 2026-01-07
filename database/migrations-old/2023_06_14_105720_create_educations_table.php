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
        Schema::create('educations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index('user_id');
            $table->enum('type', ['primary_school', 'first_high_school', 'diploma', 'pre-college', 'associate', 'bachelor', 'master', 'phd', 'other_certificates']);
            $table->string('name', 255)->nullable();
            $table->tinyInteger('university_section')->nullable();
            $table->unsignedMediumInteger('country_id')->nullable();
            $table->unsignedMediumInteger('state_id')->nullable();
            $table->unsignedMediumInteger('city_id')->nullable();
            $table->timestamp('from_date')->nullable();
            $table->timestamp('to_date')->nullable();
            $table->boolean('is_until_now')->nullable();
            $table->string('address', 500)->nullable();
            $table->float('average', 10, 0)->nullable();
            $table->string('field', 255)->nullable();
            $table->string('campus_name', 127)->nullable();
            $table->enum('degree_type', ['full_time', 'part_time'])->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected']);
            $table->string('reject_note', 1024)->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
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
};
