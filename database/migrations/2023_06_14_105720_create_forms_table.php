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
        Schema::create('forms', function (Blueprint $table) {
            $table->integer('id', true);
            $table->enum('type', ['input', 'textarea', 'date', 'file', 'checkbox', 'radio', 'done', 'html'])->nullable()->default('done');
            $table->string('label', 255)->nullable();
            $table->string('en_label', 255)->nullable();
            $table->string('content', 2000)->nullable();
            $table->string('en_content', 2000)->nullable();
            $table->string('en_text_md5', 255)->nullable();
            $table->string('en_hash_md5', 70)->nullable();
            $table->json('options')->nullable();
            $table->json('form_field')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('forms');
    }
};
