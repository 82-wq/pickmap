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
        Schema::create('applies', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->index('applies_user_id_foreign');
            $table->unsignedInteger('visa_id')->index('applies_visa_id_foreign');
            $table->unsignedInteger('country_id')->nullable()->index('applies_country_id_foreign');
            $table->unsignedInteger('state_id')->nullable()->index('applies_state_id_foreign');
            $table->integer('city_id')->nullable();
            $table->integer('label_id')->nullable();
            $table->unsignedInteger('contract_package_id')->nullable();
            $table->string('file_number')->nullable();
            $table->integer('gift_wallet')->default(0);
            $table->integer('introduction_gift_wallet')->default(0);
            $table->integer('use_gift_wallet')->default(0);
            $table->string('description', 1000)->nullable();
            $table->text('state_requirements')->nullable();
            $table->text('en_state_requirements')->nullable();
            $table->integer('estimated_time')->nullable();
            $table->string('contract_type', 190);
            $table->string('status', 20)->default('open');
            $table->integer('lawyer_id')->nullable();
            $table->integer('execution_id')->nullable();
            $table->integer('accountant_id')->nullable();
            $table->integer('audit_agent_id')->nullable();
            $table->integer('operator_id')->nullable();
            $table->enum('main_applicant', ['man', 'woman', 'both', ''])->default('man');
            $table->string('regional', 100)->nullable();
            $table->dateTime('last_review_date')->nullable();
            $table->unsignedBigInteger('last_review_date_user_id')->nullable();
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
        Schema::dropIfExists('applies');
    }
};
