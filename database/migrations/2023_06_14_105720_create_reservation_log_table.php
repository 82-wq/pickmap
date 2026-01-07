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
        Schema::create('reservation_log', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('reservation_id')->index('reservation_log_reservation_id_foreign');
            $table->timestamp('date_used')->useCurrentOnUpdate()->useCurrent();
            $table->integer('amount')->nullable();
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
        Schema::dropIfExists('reservation_log');
    }
};
