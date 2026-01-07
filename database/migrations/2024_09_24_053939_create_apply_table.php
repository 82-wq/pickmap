<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applies', function (Blueprint $table) {
            // Column Definitions
            $table->id();  // Automatically creates an auto-incrementing UNSIGNED BIGINT (primary key)

            $table->foreignId('user_id'); // Index
            $table->foreignId('visa_id'); // Index and must be NOT NULL
            $table->foreignId('country_id')->nullable(); // Index
            $table->foreignId('state_id')->nullable(); // Index
            $table->foreignId('city_id')->nullable(); // Nullable
            $table->foreignId('label_id')->nullable(); // Nullable
            $table->foreignId('contract_package_id')->nullable(); // Nullable

            $table->string('file_number', 191)->nullable(); // VARCHAR with a maximum of 191 characters
            $table->integer('gift_wallet')->default(0)->nullable(); // NOT NULL, defaults to 0
            $table->integer('introduction_gift_wallet')->default(0); // NOT NULL, defaults to 0
            $table->integer('use_gift_wallet')->default(0)->nullable(); // NOT NULL, defaults to 0
            $table->string('description', 1000)->nullable(); // VARCHAR with a maximum of 1000 characters
            $table->text('state_requirements')->nullable(); // TEXT
            $table->text('en_state_requirements')->nullable(); // TEXT
            $table->integer('estimated_time')->nullable(); // Nullable

            $table->string('contract_type', 190)->nullable(); // NOT NULL
            $table->string('status', 200)->default('in_progress'); // NOT NULL, default to 'in_progress'

            $table->integer('lawyer_id')->nullable(); // Nullable
            $table->integer('execution_id')->nullable(); // Nullable
            $table->integer('accountant_id')->nullable(); // Nullable
            $table->integer('audit_agent_id')->nullable(); // Nullable
            $table->integer('operator_id')->nullable(); // Nullable

            $table->enum('main_applicant', ['man', 'woman', 'both', ''])->nullable(); // Nullable
            $table->string('regional', 100)->nullable(); // Nullable
            $table->dateTime('last_review_date')->nullable(); // Nullable
            $table->unsignedBigInteger('last_review_date_user_id')->nullable(); // Nullable

            $table->timestamps(); // Creates created_at and updated_at TIMESTAMP fields

            $table->dateTime('last_health_date')->nullable(); // Nullable
            $table->bigInteger('last_health_date_user_id')->nullable(); // Nullable

            $table->enum('case_status', ['active', 'inactive'])->default('active')->nullable(); // Nullable
            $table->enum('contract_status', ['open', 'close', 'terminated'])->nullable(); // Nullable
            $table->enum('case_number', ['1', '2', '3', '4', '5', '6', '7', '8', '9'])->default('1')->nullable(); // Nullable
            $table->tinyInteger('is_active')->default(1)->nullable(); // Nullable
            $table->integer('contract_duration')->nullable(); // Nullable

            // Indexes
            $table->index('user_id');
            $table->index('visa_id');
            $table->index('country_id');
            $table->index('state_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('applies');
    }
}
