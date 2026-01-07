<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Addmission extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admission', function (Blueprint $table) {
            $table->id(); // This automatically creates the `id` column with auto-increment

            $table->integer('admission_for')->nullable();
            $table->date('deletion_and_addition_date')->nullable();
            $table->enum('deletion_and_deletion_session', ['unknown', 'participated', 'did_not_participate'])->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('apply_id')->nullable();
            $table->integer('visa_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->date('date_receipt_coe')->nullable();
            $table->date('date_sent_to_agent')->nullable();
            $table->string('start_term_year', 5)->nullable();
            $table->string('start_term', 20)->nullable();
            $table->string('institute', 191)->nullable();
            $table->string('course', 500)->nullable();
            $table->date('application_registration_date')->nullable();
            $table->date('date_of_receiving_the_result')->nullable();
            $table->string('description', 5000)->nullable();
            $table->enum('offer_status', ['offer_received', 'offer_not_received', 'received'])->nullable();
            $table->string('type', 50)->nullable();
            $table->integer('officer_id')->nullable();
            $table->string('sub_agent', 191)->nullable();
            $table->string('agent', 191)->nullable();
            $table->string('contact', 255)->nullable();
            $table->date('date_of_meeting_final_course')->nullable();
            $table->date('date_of_visa_lodgement')->nullable();
            $table->date('date_of_visa_grant')->nullable();
            $table->integer('priority')->nullable();
            $table->date('date_of_submission_of_gte_documents')->nullable();
            $table->enum('follow_up_status', ['followed_up', 'not_tracked'])->default('not_tracked')->nullable();
            $table->enum('commission_status', ['single step', 'multi-step'])->nullable();
            $table->enum('followup_status', ['Awaiting action', 'Receive commission', 'Student'])->nullable()->default('Awaiting action');
            $table->timestamp('end_date')->nullable();
            $table->string('description_receiving_commission', 1000)->nullable();
            $table->timestamps(); // This will create `created_at` and `updated_at` columns

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admission');
    }
}
