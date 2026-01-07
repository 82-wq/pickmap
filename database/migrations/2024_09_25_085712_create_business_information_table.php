<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use \App\Constants\BusinessInformationConstant;
class CreateBusinessInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apply_id')->references('id')->on('applies')->onDelete('cascade');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('visa_id')->references('id')->on('visas')->onDelete('cascade');
            $table->date('invitation_date_188')->nullable();
            $table->date('first_arrival_to_state')->nullable();
            $table->date('date_of_grant')->nullable();
            $table->date('length_of_stay')->nullable();
            $table->foreignId('nominated_by')->references('id')->on('states')->onDelete('cascade');
            $table->string('state_requirements_link',500)->nullable();
            $table->date('eoi_date')->nullable();
            $table->enum('state_status',BusinessInformationConstant::State_status)->default(NULL)->nullable();
            $table->enum('business_type',BusinessInformationConstant::Business_type)->default(NULL)->nullable();
            $table->date('business_acquisition_date_of_commencement')->nullable();
            $table->float('price_of_purchase_business')->nullable();
            $table->string('goodwill')->nullable();
            $table->string('equipment')->nullable();
            $table->string('business_acquisition_primary_address_of_business',500)->nullable();
            $table->text('business_acquisition_description')->nullable();
            $table->string('tenant')->nullable();
            $table->string('term_of_the_lease')->nullable();
            $table->date('lease_agreement_date_of_commencement')->nullable();
            $table->date('lease_expire_date')->nullable();
            $table->string('lease_agreement_primary_address_of_business')->nullable();
            $table->text('lease_agreement_description')->nullable();
            $table->enum('plan_to_apply', BusinessInformationConstant::Plan_to_apply)->default(NULL)->nullable();
            $table->enum('employee_status',BusinessInformationConstant::Employee_status)->default(NULL)->nullable();

            $table->string('net_assets',191)->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->tinyInteger('state_employee_requirement')->default(0)->nullable();
            $table->string('employee_requirement_description',5000)->nullable();
            $table->text('additional_information')->nullable();
            $table->text('migration_agent_comment_1')->nullable();
            $table->text('migration_agent_comment_2')->nullable();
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
        Schema::dropIfExists('business_information');
    }
}
