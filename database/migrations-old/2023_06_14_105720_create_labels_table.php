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
        Schema::create('labels', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('visa_id');
            $table->string('name', 255);
            $table->string('en_name', 255)->nullable();
            $table->string('bg_color', 20)->default('#000000');
            $table->string('text_color', 20)->nullable()->default('#000000');
            $table->integer('position')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('labels');
    }
};
