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
        Schema::create('medias', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable()->index('apply_id');
            $table->integer('user_id')->index('user_id');
            $table->integer('visa_id')->nullable();
            $table->integer('document_id')->nullable();
            $table->string('path', 500)->nullable();
            $table->enum('status', ['notsend', 'pendding', 'accept', 'reject'])->default('notsend')->index('status');
            $table->text('note')->nullable();
            $table->enum('status_submit', ['submit', 'not submit', 'no one'])->nullable()->default('no one');
            $table->string('admin_note', 500)->nullable();
            $table->timestamps();
            $table->integer('new_doc_id')->nullable();
            $table->integer('new_user_id')->nullable();
            $table->integer('is_for_user')->nullable();
            $table->string('relationship', 255)->nullable();
            $table->integer('expert_id')->nullable();
            $table->tinyInteger('is_okey')->nullable();
            $table->tinyInteger('is_convert')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('medias');
    }
};
