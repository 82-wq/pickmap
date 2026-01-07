<?php

namespace App\Exports;

use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
class UserExport implements FromCollection,WithHeadings
{

    private $from_date;
    private $to_date;
    private $register_from;
    private $columns;
//
    public function __construct($request){
        $this->from_date = $request['from_date']??null;
        $this->to_date = $request['to_date']??null;
        $this->register_from = 'application';//$request['register_from']??null;
        $this->columns = $request['columns']??['first_name','last_name','email','country_code','mobile'];
    }
    public function collection()
    {
        $users = User::query();
        if(!empty($this->from_date) &&  !empty($this->to_date)){
            $from_date = Carbon::parse($this->from_date);
            $to_date = Carbon::parse($this->to_date);
            $users = $users->whereBetween('created_at', [$from_date, $to_date]);
        }
//        if(!empty($this->register_from)){
//            $users = $users->where('register_from',$this->register_from);
//        }
        $users = $users->orderBy('created_at', 'desc');
        $users = $users->limit(10)->select($this->columns)->get();
        return $users;
    }


    public function headings(): array // Method to return the headings
    {
        return [
            'First Name', // Corresponds to the 'first_name' column
            'Last Name',  // Corresponds to the 'last_name' column
            'Email',      // Corresponds to the 'email' column
            'Country code',  // Corresponds to the 'last_name' column
            'Mobile'      // Corresponds to the 'mobile' column
        ];
    }
}
