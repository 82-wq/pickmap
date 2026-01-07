<?php

namespace App\Http\Resources\Application\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Models\Label;
use Illuminate\Http\Resources\Json\JsonResource;

class AdmissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status'  => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            //اولویت پذیرش
            'priority' => $this->priority,
            //رشته
            'course' => $this->course,
            //وضعیت پذیرش
            'offer_status' => $this->offer_status,
            'offer_status_translation' => __($this->offer_status),
            //مقطع تحصیلی
            'type' => $this->type,
            'type_translation' => __($this->type),
            //سال
            'start_term_year' => $this->start_term_year,
            //شروع ترم
            'start_term' => $this->start_term,
            //تاریخ اپلای
            'application_registration_date' => $this->show_application_registration_date,
            //ارسال مدارک GTE
            'date_of_submission_of_gte_documents' => $this->show_date_of_submission_of_gte_documents,
            // آفر مشروط
            'date_of_receiving_the_first_result' => $this->show_date_of_receiving_the_first_result,
            //آفر نهایی
            'date_of_receiving_the_result' => $this->show_date_of_receiving_the_result,
            // دریافت COE
            'date_receipt_coe' => $this->show_date_receipt_coe,
            //تاریخ دیفر
            'date_of_deffer' => $this->show_date_of_deffer,
            // تاریخ لاج ویزا
            'date_of_visa_lodgement' => $this->show_date_of_visa_lodgement,
            //تاریخ دریافت نتیجه ویزا
            'date_of_visa_grant' => $this->show_date_of_visa_grant,
            //تاریخ جلسه حذف و اضافه
            'deletion_and_addition_date' => $this->show_deletion_and_addition_date,

            //دانشگاه/کالج/مدرسه
            'institute' => !empty($this->instituteData) ? [
                'id' => $this->instituteData->id,
                'name' => $this->instituteData->name,
                'code' => $this->instituteData->code,
                'type' => $this->instituteData->type,
            ] : null,

            //دانشکده/پردیس
            'campus' => !empty($this->campus) ? [
                'id' => $this->campus->id,
                'name' => $this->campus->name,
            ] : null

        ];
    }
}
