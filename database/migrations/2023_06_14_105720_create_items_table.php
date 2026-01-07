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
        Schema::create('items', function (Blueprint $table) {
            $table->increments('id');
            $table->string('itemable_type')->nullable();
            $table->unsignedBigInteger('itemable_id')->nullable();
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('en_name')->nullable();
            $table->enum('type', ['text', 'checkbox', 'input', 'select', 'file', 'date'])->default('text');
            $table->string('enum', 500)->nullable();
            $table->string('description', 1000)->nullable();
            $table->string('link', 2000)->nullable();
            $table->boolean('more_info')->default(false);
            $table->integer('position')->default(0);
            $table->enum('for', ['ExecutiveSteps', 'AccountingSteps'])->default('ExecutiveSteps');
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
        Schema::dropIfExists('items');
    }
};
