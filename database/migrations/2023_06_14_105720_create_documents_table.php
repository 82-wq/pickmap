<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable();
            $table->string('name', 70)->nullable();
            $table->boolean('need_confirm_by_user')->nullable();
            $table->boolean('is_for_user')->nullable();
            $table->integer('new_document_id')->nullable();
            $table->string('en_name', 255)->nullable();
            $table->enum('type', ['image', 'video', 'audio', 'document'])->default('image');
            $table->string('mimes', 80)->nullable();
            $table->integer('max_size')->nullable();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('documents');
    }
};
