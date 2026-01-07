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
        Schema::create('user_structure', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable()->index('apply_id');
            $table->integer('user_id')->index('user_id');
            $table->integer('structure_id');
            $table->string('value', 500);
            $table->enum('status', ['waiting', 'accepted', 'notAccepted'])->default('waiting')->index('status');
            $table->integer('error_id')->nullable();
            $table->string('note', 200)->nullable();
            $table->integer('created_id')->nullable();
            $table->integer('updated_id')->nullable();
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
        Schema::dropIfExists('user_structure');
    }
};
