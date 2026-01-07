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
        Schema::create('user_item', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('apply_id')->nullable();
            $table->unsignedBigInteger('user_id')->index('user_item_user_id_foreign');
            $table->integer('visa_id')->nullable();
            $table->unsignedInteger('item_id')->index('user_item_item_id_foreign');
            $table->string('value')->nullable();
            $table->enum('status', ['waiting', 'accepted', 'notAccepted'])->default('waiting');
            $table->string('note', 200)->nullable();
            $table->string('for', 190);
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
        Schema::dropIfExists('user_item');
    }
};
