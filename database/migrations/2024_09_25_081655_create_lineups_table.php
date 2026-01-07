<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLineupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lineups', function (Blueprint $table) {
            $table->increments('id'); // Primary key auto-incremented (int)
            $table->foreignId('category_id')->nullable(); // Category ID (int) nullable
            $table->string('name', 255); // Name (varchar, 255) not nullable
            $table->string('en_name', 255)->nullable(); // English name (varchar, 255) nullable
            $table->tinyInteger('is_send_alert')->default(0); // Send alert (tinyint) default value 0
            $table->integer('max_month')->nullable(); // Max number of months (int) nullable
            $table->integer('period_month')->nullable(); // Period in months (int) nullable
            $table->string('title', 255)->nullable(); // Title (varchar, 255) nullable
            $table->string('text', 1000)->nullable(); // Text (varchar, 1000) nullable
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lineups');
    }
}
