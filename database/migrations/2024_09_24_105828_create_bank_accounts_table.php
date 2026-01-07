<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            // Column Definitions
            $table->bigIncrements('id')->unsigned(); // Auto-incrementing primary key

            // Account fields
            $table->string('name', 191)->nullable(); // Account name, nullable
            $table->string('account_owner', 191)->nullable(); // Account owner name, nullable
            $table->string('account_number', 191)->nullable(); // Account number, nullable
            $table->string('sheba_number', 255)->nullable(); // Sheba number, nullable
            $table->string('cart_number', 255)->nullable(); // Cart number, nullable
            $table->tinyInteger('is_active')->nullable()->default(0); // Active status, default to 0 (inactive)
            $table->integer('sort')->nullable()->default(0); // Sort order, default to 0

            // Timestamps
            $table->timestamps(0); // Creates created_at and updated_at with default CURRENT_TIMESTAMP
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bank_accounts');
    }
}
