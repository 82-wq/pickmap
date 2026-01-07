<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('filenotes', function (Blueprint $table) {
            $table->integer('id', true);
            $table->foreignId('apply_id')->nullable();
            $table->foreignId('user_id');
            $table->foreignId('visa_id');
            $table->foreignId('creator_id');
            $table->foreignId('reservation_id')->nullable();
            $table->string('subject')->nullable();
            $table->timestamp('date_used')->nullable();
            $table->text('description')->nullable();
            $table->integer('amount')->nullable();
            $table->enum('unit',\App\Constants\FileNoteConstant::UNITS)->nullable();
            $table->enum('department', \App\Constants\FileNoteConstant::DEPARTMENTS)->nullable();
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
        Schema::dropIfExists('filenotes');
    }
};
