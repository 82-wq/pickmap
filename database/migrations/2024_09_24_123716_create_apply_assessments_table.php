<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyAssessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_assessments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->bigInteger('apply_id')->unsigned();
            $table->bigInteger('visa_id')->unsigned();
            $table->bigInteger('apply_assessment_operator_id')->unsigned()->nullable()->comment('کارشناس پرونده اسسمنت');
            $table->bigInteger('job_code_id')->unsigned()->nullable()->comment('کد شغلی');
            $table->bigInteger('submit_assessment_operator_id')->unsigned()->nullable()->comment('کارشناس ثبت اسسمنت');
            $table->bigInteger('appraiser_organization_id')->unsigned()->comment('سازمان ارزیاب');
            $table->date('assessment_submit_date')->nullable()->comment('تاریخ ثبت اسسمنت');
            $table->string('reference_number', 191)->nullable()->comment('کد مرجع');
            $table->tinyInteger('appraiser_organization_has_comment')->nullable()->default(0)->comment('سازمان ارزیاب کامنت دارد؟');
            $table->date('appraiser_organization_comment_date')->nullable()->comment('تاریخ کامنت سازمان ارزیاب');
            $table->enum('assessment_result', ['positive', 'negative'])->nullable()->comment('نتیجه اسسمنت');
            $table->date('assessment_result_date')->nullable()->comment('تاریخ دریافت نتیجه اسسمنت');
            $table->enum('assessment_score', ['advanced_diploma_degree', 'bachelor_degree', 'master_degree', 'doctoral_degree'])->nullable()->comment('امتیاز تحصیلی اسسمنت');
            $table->timestamps(0); // This will create created_at and updated_at with precision.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_assessments');
    }
}
