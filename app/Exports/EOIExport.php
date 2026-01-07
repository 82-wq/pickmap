<?php

namespace App\Exports;

use App\Models\Apply;
use App\Models\ApplyAssessment;
use App\Models\EOI;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
class EOIExport implements FromCollection,WithHeadings
{
    private $request;
    public function __construct($request){
        $this->request = $request??null;
    }
    public function collection()
    {
        $data = EOI::Filter($this->request);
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
        $data = $data->with(['eoiLastLog','jobCode']);
        $list = $data->get();


        $arr = [];

        if(!empty($list)){
            foreach ($list as $k => $item){
                $arr[$k] = [
                    'client' => $item->apply->user->full_name??'--',
                    'type' => $item->type??'--',
                    'job_code_code' => $item->jobCode->code??'',
                    'job_code_name' => $item->jobCode->name??'',
                    'user' => $item->user->full_name??'--',
                    'state' => $item->state->name??'--',
                    'subclass' => $item->subclass??'--',
                    'status' => __($item->status??''),
                    'created_at' =>$item->show_created_at??'',
                    'updated_at' =>$item->show_updated_at??'',
                    'operator' =>$item->operator->full_name??'--',
                ];
            }
        }
        return collect($arr);
    }


    public function headings(): array // Method to return the headings
    {
        return [
            'کلاینت',
            'نوع',
            'کدشغلی',
            'عنوان کد شغلی',
            'ثبت EOI برای',
            'ایالت',
            'سابکلس',
            'وضعیت EOI',
            'تاریخ ایجاد',
            'تاریخ آخرین آپدیت',
            'ثبت توسط',
        ];
    }

}
