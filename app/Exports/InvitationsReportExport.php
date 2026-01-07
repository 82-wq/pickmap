<?php

namespace App\Exports;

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
class InvitationsReportExport implements FromCollection,WithHeadings
{
    private $request;
    public function __construct($request){
        $this->request = $request??null;
    }
    public function collection()
    {
        $data = Invitation::Filter($this->request);
        if(!checkAccessAllApply()){
            $data->whereHas('apply', function ($query) {
                return $query->whereIn('id',findOperatorApplyIDs());
            });
        }
        if ($this->request->date_type && $this->request->from_date)
            $data = $data->where($this->request->date_type,'>=',Carbon::parse($this->request->from_date));
        if ($this->request->date_type && $this->request->to_date)
            $data = $data->where($this->request->date_type,'<=',Carbon::parse($this->request->to_date));

        $data = $data->orderBy('id', 'DESC');
        $list = $data->get();


        $arr = [];

        if(!empty($list)){
            foreach ($list as $k => $item){
                $arr[$k] = [
                    'client' => $item->user->full_name??'--',
                    'job_code_code' => $item->job_code->code??'',
                    'job_code_name' => $item->job_code->name??'',
                    'state' => $item->state->name??'--',
                    'subclass' => $item->subclass??'--',
                    'date_of_Registration_eoi' => $item->show_date_of_Registration_eoi??'',
                    'first_invitation_date' => $item->show_first_invitation_date??'',
                    'first_invitation_deadline' => $item->show_first_invitation_deadline??'',
                    'state_application_registration_date' => $item->show_state_application_registration_date??'',
                    'appraiser_organization_comment_date' => $item->show_appraiser_organization_comment_date??'',
                    'final_invitation_result' => __($item->final_invitation_result??''),
                    'receiving_final_invitation_date' => $item->show_receiving_final_invitation_date??'',
                    'lodge_date' => $item->show_lodge_date??'',
                    'lodge_status_of_case' => __($item->lodge_status_of_case??''),
                    'visa_result_date' => $item->show_visa_result_date??'',
                    'visa_result' => __($item->visa_result??''),
                ];
            }
        }
        return collect($arr);
    }


    public function headings(): array // Method to return the headings
    {
        return [
            'کلاینت',
            'کدشغلی',
            'عنوان کد شغلی',
            'ایالت',
            'سابکلس',
            'ثبت EOI',
            'دریافت دعوتنامه اولیه',
            'ددلاین دعوتنامه اولیه',
            'ثبت اپلیکیشن ایالتی',
            'کامنت سازمان ارزیاب',
            'نتیجه دعوتنامه نهایی',
            'دریافت دعوتنامه نهایی',
            'تاریخ لاج',
            'وضعیت لاج پرونده',
            'دریافت نتیجه ویزا',
            'نتیجه ویزا',
        ];
    }

}
