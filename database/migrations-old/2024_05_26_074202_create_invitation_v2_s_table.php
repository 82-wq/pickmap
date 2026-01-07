<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvitationV2STable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('apply_id')->references('id')->on('applies')->onDelete('cascade');
            $table->foreignId('visa_id')->references('id')->on('visas')->onDelete('cascade');
            $table->foreignId('invitation_operator_id')->comment('کارشناس دعوتنامه')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('job_code_id')->comment('کد شغلی')->references('id')->on('job_codes')->onDelete('cascade');
            $table->date('date_of_Registration_eoi')->comment('تاریخ ثبت EOI')->nullable();
            $table->integer('score_eoi')->comment('امتیاز EOI')->nullable();
            $table->enum('subclass',\App\Constants\InvitationsConstant::SubclassKey)->nullable();
            $table->enum('state',\App\Constants\InvitationsConstant::StateKey)->nullable();
            $table->date('first_invitation_date')->comment('تاریخ دریافت دعوت نامه اولیه')->nullable();
            $table->date('first_invitation_deadline')->comment('ددلاین دعوت نامه اولیه')->nullable();
            $table->date('state_application_registration_date')->comment('تاریخ ثبت اپلیکیشن ایالتی')->nullable();
            $table->enum('final_invitation_result',\App\Constants\InvitationsConstant::FinalInvitationResultKey)->comment('نتیجه دعوت نامه نهایی')->nullable();
            $table->date('receiving_final_invitation_date')->comment('تاریخ دریافت دعوت نامه نهایی')->nullable();
            $table->enum('lodge_status_of_case',\App\Constants\InvitationsConstant::LodgeStatusOfCaseKey)->comment('وضعیت لاج پرونده')->nullable();
            $table->date('lodge_date')->comment('تاریخ لاج')->nullable();
            $table->foreignId('apply_operator_id')->comment('کارشناس ویزا')->references('id')->on('users')->onDelete('cascade');
            $table->enum('visa_result',\App\Constants\InvitationsConstant::VisaResultKey)->comment('نتیجه ویزا')->nullable();
            $table->date('visa_result_date')->comment('تاریخ دریافت نتیجه ویزا')->nullable();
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
        Schema::dropIfExists('invitations');
    }
}
