<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_packages', function (Blueprint $table) {
            // Column Definitions
            $table->id();  // Creates an auto-incrementing UNSIGNED BIGINT (primary key)

            // Optional fields with NULL allowed
            $table->foreignId('visa_id')->nullable(); // Nullable Visa ID
            $table->string('fa_name', 100)->nullable(); // Persian name, nullable
            $table->string('en_name', 100)->nullable(); // English name, nullable
            $table->text('description')->nullable(); // Description, nullable
            $table->integer('fivex_credit_amount')->nullable(); // Nullable credit amount
            $table->string('packages_image', 100)->nullable(); // Image path/filename, nullable

            // Timestamps for created and updated
            $table->datetime('created_at')->nullable(); // Nullable created_at timestamp
            $table->datetime('updated_at')->nullable(); // Nullable updated_at timestamp
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_packages');
    }
}
