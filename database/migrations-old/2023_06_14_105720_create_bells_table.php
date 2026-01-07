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
        Schema::create('bells', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('visa_id')->nullable();
            $table->string('bellable_type', 500)->nullable();
            $table->integer('bellable_id')->nullable();
            $table->string('title', 255)->nullable();
            $table->string('en_title', 255)->nullable();
            $table->text('text')->nullable();
            $table->text('en_text')->nullable();
            $table->enum('type', ['normal', 'warning', 'danger', 'success', 'amazing'])->default('normal');
            $table->boolean('is_read')->default(false);
            $table->integer('expert_id')->nullable();
            $table->timestamp('show_date')->nullable();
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
        Schema::dropIfExists('bells');
    }
};
