<?php

namespace App\Exports;

use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplyAssessment;
use App\Models\EOI;
use App\Models\Invitation;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
class AddmissionReportExport implements FromCollection,WithHeadings
{
    private $request;
    public function __construct($request){
        $this->request = $request??null;
    }
    public function collection()
    {
        $q = Admission::query()
            ->latest()
            ->with(['user:id,first_name,last_name','apply','visa','institute','campus']);

        if ($this->request->country_id)
            $q->where('country_id',$this->request->country_id);

        if ($this->request->institute)
            $q->where('institute',$this->request->institute);

        if ($this->request->user_id)
            $q->where('user_id',$this->request->user_id);

        if ($this->request->officer_id)
            $q->where('officer_id',$this->request->officer_id);

        if ($this->request->campus_id)
            $q->where('campus_id',$this->request->campus_id);

        if ($this->request->start_term)
            $q->where('start_term',$this->request->start_term);

        if ($this->request->start_term_year)
            $q->where('start_term_year',$this->request->start_term_year);

        if ($this->request->followup_status)
            $q->where('followup_status',$this->request->followup_status);

        if ($this->request->type)
            $q->where('type',$this->request->type);

        if ($this->request->offer_status)
            $q->where('offer_status',$this->request->offer_status);

        if ($this->request->agent)
            $q->where('agent',$this->request->agent);

        if ($this->request->sub_agent)
            $q->where('sub_agent',$this->request->sub_agent);

        if ($this->request->date_type && $this->request->from_date)
            $q->where($this->request->date_type,'>=',new Carbon($this->request->from_date));

        if ($this->request->date_type && $this->request->to_date)
            $q->where($this->request->date_type,'<=',new Carbon($this->request->to_date));

        $q = $q->orderBy('id', 'DESC');
        $list = $q->get();
        $arr = [];

        if(!empty($list)){
            foreach ($list as $k => $item){
                $institute  = $item->institute()->first();
                $dateArr = '';
                $priceArr = '';
                $admissionFollowUpCommission = $item->admissionFollowUpCommission();
                if($admissionFollowUpCommission && !empty($admissionFollowUpCommission)){
                    foreach ($admissionFollowUpCommission as $commission){
                        $dateArr = $dateArr . $commission->price . ', ';
                        $priceArr = $priceArr . $commission->date . ', ';
                    }
                }
                $arr[$k] = [
                    'client' => $item->user->full_name??'--',
                    'institute_name' => $institute->name??'',
                    'course' => $item->course??'',
                    'agent' => $item->agent??'',
                    'start_term' => $item->start_term??'',
                    'start_term_year' => $item->start_term_year??'',
                    'date_of_meeting_final_course' => $item->show_date_of_meeting_final_course??'',
                    'date_sent_to_agent' => $item->show_date_sent_to_agent??'',
                    'application_registration_date' => $item->show_application_registration_date??'',
                    'date_of_receiving_the_first_result' => $item->show_date_of_receiving_the_first_result??'',
                    'date_of_receiving_the_result' => $item->show_date_of_receiving_the_result??'',
                    'date_receipt_coe' => $item->show_date_receipt_coe??'',
                    'date_of_visa_lodgement' => $item->show_date_of_visa_lodgement??'',
                    'date_of_visa_grant' => $item->show_date_of_visa_grant??'',
                    'deletion_and_addition_date' => $item->show_deletion_and_addition_date??'',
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
            'دانشگاه',
            'رشته',
            'ایجنت',
            'شروع ترم',
            'سال',
            'تاریخ برگزاری جلسه تعیین رشته نهایی',
            'تاریخ ارسال به ایجنت',
            'تاریخ اپلای',
            'تاریخ دریافت آفر مشروط',
            'تاریخ دریافت آفر نهایی',
            'تاریخ دریافت COE',
            'تاریخ لاج ویزا',
            'تاریخ دریافت نتیجه ویزا',
            'تاریخ جلسه حذف و اضافه',
            '',
            'مبلغ دلاری کمیسیون',
            'تاریخ کمیسیون',
        ];
    }

}
