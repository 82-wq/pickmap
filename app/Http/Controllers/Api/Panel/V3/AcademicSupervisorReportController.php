<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplyContractReportResource;
use App\Http\Resources\Panel\V3\ApplySurveyReportResource;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Carbon\Carbon;
use Carbon\WeekDay;
use Illuminate\Http\Request;

class AcademicSupervisorReportController extends Controller
{
    protected $feature = 'student-visa-supervisor-report';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {

        $start_date = $request->has('from_date') && !empty($request->get('from_date')) ? $request->get('from_date') : Carbon::now()->startOfWeek();
        $to_date = $request->has('to_date') && !empty($request->get('to_date')) ? $request->get('to_date') : Carbon::now();

        $entry_contract = Apply::query()
            ->where('visa_id',8)
            ->whereBetween('contract_start_date', [$start_date, $to_date])
            ->count();

        $delivery_date_to_executive = Apply::query()
            ->where('visa_id',8)
            ->whereBetween('delivery_date_to_executive', [$start_date, $to_date])
            ->count();

        $file_apply = Admission::query()->whereBetween('application_registration_date', [$start_date, $to_date])->count();

        $date_of_receiving_the_first_result = Admission::query()->whereBetween('date_of_receiving_the_first_result', [$start_date, $to_date])->count();

        $date_of_receiving_the_result = Admission::query()->whereBetween('date_of_receiving_the_result', [$start_date, $to_date])->count();

        $date_of_visa_lodgement = Admission::query()->whereBetween('date_of_visa_lodgement', [$start_date, $to_date])->count();


        $sop_write_date = Admission::query()->whereBetween('sop_write_date', [$start_date, $to_date])->count();
        $gs_write_date = Admission::query()->whereBetween('gs_write_date', [$start_date, $to_date])->count();

        $date_of_visa_grant = Admission::query()
            ->where(['offer_status'=>'Visa granted'])
            ->whereBetween('date_of_visa_grant', [$start_date, $to_date])->count();

        $date_of_visa_rejected = Admission::query()
            ->where(['offer_status'=>'Visa refused'])
            ->whereBetween('date_of_visa_grant', [$start_date, $to_date])->count();

        $return = [
            'entry_contract' => $entry_contract, // قرارداد ورودی
            'delivery_to_operator' => $delivery_date_to_executive, // تحویل به کارشناس
            'file_apply' => $file_apply, // اپلای پرونده
            'offer_receive' => $date_of_receiving_the_first_result, // دریافت آفر
            'get_final_acceptance' => $date_of_receiving_the_result, // دریافت پذیرش نهایی
            'visa_lodge' => $date_of_visa_lodgement,

            'visa_grant' => $date_of_visa_grant,
            'visa_reject' => $date_of_visa_rejected,

            'sop_count' => $sop_write_date,
            'gs_count' => $gs_write_date,
            'start_date' => Carbon::parse($start_date)->format('Y/m/d'),
            'to_date' => Carbon::parse($to_date)->format('Y/m/d'),
        ];
        return success_true($return);
    }
}
