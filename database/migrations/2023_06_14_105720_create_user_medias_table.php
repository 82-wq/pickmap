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
        Schema::create('user_medias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('document_id');
            $table->string('mediaable_type', 127)->index('mediaable_type');
            $table->unsignedBigInteger('mediaable_id')->index('mediaable_id');
            $table->integer('apply_id')->nullable();
            
            // trello link : https://trello.com/c/HHotYyeO
            $table->string('note_history', 1024)->nullable();

            $table->string('file', 500)->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->nullable();
            $table->string('reject_note', 1024)->nullable();
            $table->string('admin_note', 1024)->nullable();
            $table->string('user_note', 1024)->nullable();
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
        Schema::dropIfExists('user_medias');
    }
};
