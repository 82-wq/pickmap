<?php

namespace App\Exports;

use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplyAssessment;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
class StudyVisaGrantExport implements FromCollection,WithHeadings
{
    private $request;
    public function __construct($request){
        $this->request = $request??null;
    }
    public function collection()
    {
        $list = Admission::Filter($this->request);
        if($this->request->offer_status && !empty($this->request->offer_status)){
            $list = $list->where('offer_status', $this->request->offer_status);
        }else{
            $list = $list->whereIn('offer_status',
                                   [
                                       'Visa granted', //ویزا دریافت شد
                                       'offer_received', //آفر دریافت شد
                                       'receive COE', //COE دریافت شد
                                       'visa lodge', //ویزا لاج شد
                                   ]
            );
        }

        if($this->request->with_ended && $this->request->with_ended == '1'){
            $list = $list->whereNotNull('end_date');
        }else if($this->request->with_ended && $this->request->with_ended == '0'){
            $list = $list->whereNull('end_date');
        }else{
            //$list = $list->whereNull('end_date');
        }
        if($this->request->has_reminder_date && !empty($this->request->has_reminder_date)){
            $list = $list->whereNotNull('reminder_date');
        }

        if($this->request->filter_date_by
           && !empty($this->request->filter_date_by
                     &&  !empty($this->request->start_date_at)
                     &&  !empty($this->request->end_date_at)
            )){
            $list = $list->whereBetween(
                $this->request->filter_date_by,
                [$this->request->start_date_at,$this->request->end_date_at]);

        }

        $list = $list->with(['user', 'apply', 'instituteData'])
            ->with(['admissionFollowUpCommission'])
            ->withCount(['admissionFollowUpCommission'])
            ->orderBy('date_of_visa_grant', 'DESC')
            ->orderBy('date_receipt_coe', 'DESC');

        $list = $list->get();


        $arr = [];

        if(!empty($list)){
            foreach ($list as $k => $item){
                $dateArr = '';
                $priceArr = '';
                $admissionFollowUpCommission = $item->admissionFollowUpCommission;
                if($admissionFollowUpCommission && !empty($admissionFollowUpCommission)){
                    foreach ($admissionFollowUpCommission as $commission){
                        $dateArr = $dateArr . ("$".$commission->price.', ');
                        $priceArr = $priceArr . $commission->date . ', ';
                    }
                }
                $arr[$k] = [
                    'client' => $item->apply->user->full_name??'',
                    'client_en_name' => ($item->apply->user->en_first_name??'') . ' ' . ($item->apply->user->en_last_name??''),
                    'instituteData' => $item->instituteData->name??'',
                    'course' => $item->course??'',
                    'type' => $item->type?__($item->type):'',
                    'start_term_year' => $item->start_term_year??'',
                    'start_term' => $item->start_term??'',
                    'agent' => $item->agent??'',
                    'sub_agent' => $item->sub_agent??'',
                    'deletion_and_addition_date' => $item->show_deletion_and_addition_date??'',
                    'commission_status_translation' => $item->commission_status_translation??'',
                    'admission_follow_up_commission_count' => $item->admission_follow_up_commission_count??'',
                    'followup_status_translate' => $item->followup_status_translate??'',
                    'offer_status_translate' => $item->offer_status_translate??'',
                    'reminder_date' => $item->show_reminder_date??'',
                    'sop_writer_user' => $item->sopWriter->full_name??'',
                    'sop_write_date' => $item->show_sop_write_date??'',
                    'gsWriter' => $item->gsWriter->full_name??'',
                    'university_gs_writer_date' => $item->show_university_gs_writer_date??'',
                    'visa_form_write_date' => $item->show_visa_form_write_date??'',
                    'date_of_meeting_final_course' => $item->show_date_of_meeting_final_course??'',
                    'date_sent_to_agent' => $item->show_date_sent_to_agent??'',
                    'application_registration_date' => $item->show_application_registration_date??'',
                    'date_of_submission_of_gte_documents' => $item->show_date_of_submission_of_gte_documents??'',
                    'date_of_receiving_the_first_result' => $item->show_date_of_receiving_the_first_result??'',
                    'date_of_receiving_the_result' => $item->show_date_of_receiving_the_result??'',
                    'date_receipt_coe' => $item->show_date_receipt_coe??'',
                    'date_of_deffer' => $item->show_date_of_deffer??'',
                    'date_of_visa_lodgement' => $item->show_date_of_visa_lodgement??'',
                    'date_of_visa_grant' => $item->show_date_of_visa_grant??'',

                    '--' => '',
                    'commission_price' => $priceArr,
                    'commission_date' => $dateArr,

                ];
            }
        }
        return collect($arr);
    }


    public function headings(): array // Method to return the headings
    {
        return [
            'کلاینت',
            'نام انگلیسی کلاینت',
            'نام موسسه آموزشی',
            'رشته',
            'مقطع تحصیلی',
            'سال',
            'شروع ترم',
            'Agent',
            'Sub Agent',
            'تاریخ جلسه حذف و اضافه',
            'نوع کمیسیون',
            'تعداد کمیسیون',
            'وضعیت پیگیری',
            'وضعیت پذیرش',
            'یادآوری',
            'نگارنده SOP',
            'SOP write date',
            'نگارنده GS دانشگاه',
            'University GS write date',
            'Visa form write date',
            'تاریخ برگزاری جلسه تعیین رشته نهایی',
            'تاریخ ارسال به ایجنت',
            'تاریخ اپلای',
            'تاریخ ارسال مدارک GTE',
            'تاریخ دریافت آفر مشروط',
            'تاریخ دریافت آفر نهایی',
            'تاریخ دریافت COE',
            'تاریخ دیفر',
            'تاریخ لاج ویزا',
            'تاریخ دریافت نتیجه ویزا',
            '',
            'مبلغ دلاری کمیسیون',
            'تاریخ کمیسیون',
        ];
    }

}
