<?php

namespace App\Exports;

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
class ApplyAssessmentExport implements FromCollection,WithHeadings
{
    private $request;
    public function __construct($request){
        $this->request = $request??null;
    }
    public function collection()
    {
        $data = ApplyAssessment::Filter($this->request);

        if(!checkAccessAllApply()){
            $data->whereHas('apply', function ($query) {
                return $query->whereIn('id',findOperatorApplyIDs());
            });
        }

        if ($this->request->date_type && $this->request->from_date)
            $data = $data->where($this->request->date_type,'>=',Carbon::parse($this->request->from_date));
        if ($this->request->date_type && $this->request->to_date)
            $data = $data->where($this->request->date_type,'<=',Carbon::parse($this->request->to_date));

        $data = $data->orderBy('id', 'ASC');

        $list = $data->get();


        $arr = [];

        if(!empty($list)){
            foreach ($list as $k => $item){
                $arr[$k] = [
                    'client' => $item->user->full_name??'--',
                    'appraiser_organization_code' => $item->appraiser_organization->code??'--',
                    'job_code_code' => $item->job_code->code??'--',
                    'job_code_name' => $item->job_code->name??'--',
                    'apply_assessment_operator' => $item->apply_assessment_operator->full_name??'--',
                    'complete_document_date' => $item->show_complete_document_date??'',
                    'assessment_submit_date' => $item->show_assessment_submit_date??'',
                    'assessment_result' => __($item->assessment_result??''),
                    'assessment_result_date' => $item->show_assessment_result_date??'',
                ];
            }
        }
        return collect($arr);
    }


    public function headings(): array // Method to return the headings
    {
        return [
            'کلاینت',
            'سازمان ارزیاب',
            'کدشغلی',
            'عنوان کد شغلی',
            'کارشناس پرونده اسسمنت',
            'تکمیل مدارک',
            'ثبت اسسمنت',
            'نتیجه اسسمنت',
            'تاریخ دریافت نتیجه اسسمنت',
        ];
    }

}
