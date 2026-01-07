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
        Schema::create('missions', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->nullable();
            $table->string('en_name', 255)->nullable();
            $table->string('text_md5', 500)->nullable();
            $table->string('hash_md5', 70)->nullable();
            $table->string('en_text_md5', 255)->nullable();
            $table->string('en_hash_md5', 70)->nullable();
            $table->string('description', 1000)->nullable();
            $table->string('en_description', 200)->nullable();
            $table->string('link', 1000)->nullable();
            $table->integer('old_id')->nullable();
            $table->tinyInteger('is_head')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('missions');
    }
};
