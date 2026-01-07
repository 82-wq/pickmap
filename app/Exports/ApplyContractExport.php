<?php

namespace App\Exports;

use App\Models\Apply;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
class ApplyContractExport implements FromCollection,WithHeadings
{
    private $request;
    public function __construct($request){
        $this->request = $request??null;
    }
    public function collection()
    {
        $list = Apply::Filter($this->request);
//        if(!checkAccessAllApply()){
//            $list->whereIn('id',findOperatorApplyIDs());
//        }
        if ($this->request->date_type && $this->request->from_date)
            $list = $list->where($this->request->date_type,'>=',new Carbon($this->request->from_date));
        if ($this->request->date_type && $this->request->to_date)
            $list = $list->where($this->request->date_type,'<=',new Carbon($this->request->to_date));

        $list = $list->with(['user']);


        $list = $list->orderBy('id','ASC');

        $list = $list->get();

        $arr = [];

        if(!empty($list)){
            foreach ($list as $k => $item){
                $arr[$k] = [
                    'Client' => $item->user->full_name??'--',
                    'Visa' => $item->visa->full_name??'--',
                    'Package' => $item->package->en_name??'--',
                    'Label' => $item->label->full_name??'--',
                    'Status' => __($item->status),
                    'Operator' => $item->operator->full_name??'--',
                    'contract_start_date' => $item->show_contract_start_date??'',
                    'contract_end_date' => $item->show_contract_end_date??'',
                    'delivery_date_to_executive' => $item->show_delivery_date_to_executive??'',
                    'delivery_date_to_client' => $item->show_delivery_date_to_client??'',
                    'contract_renewal_end_date' => $item->show_contract_renewal_end_date??'',
                ];
            }
        }
        return collect($arr);
    }


    public function headings(): array // Method to return the headings
    {
        return [
            'کلاینت', // Corresponds to the 'Client' column
            'ویزا', // Corresponds to the 'Visa' column
            'پکیج', // Corresponds to the 'Package' column
            'مرحله', // Corresponds to the 'Label' column
            'وضعیت پرونده', // Corresponds to the 'Status' column
            'کارشناس پرونده', // Corresponds to the 'Status' column
            'تاریخ شروع قرارداد', // Corresponds to the 'contract_start_date' column
            'تاریخ پایان قرارداد', // Corresponds to the 'contract_end_date' column
            'تحویل به تیم اجرا', // Corresponds to the 'delivery_date_to_executive' column
            'تحویل به کلاینت', // Corresponds to the 'delivery_date_to_client' column
            'تاریخ پایان تمدید قرارداد', // Corresponds to the 'contract_renewal_end_date' column
        ];
    }

}
