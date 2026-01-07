<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplySummeryResource;
use App\Http\Resources\Panel\V3\BusinessInformationReportResource;
use App\Http\Resources\Panel\V3\DeclaringEntryIntoStateReportResource;
use App\Http\Resources\Panel\V3\ExpiredVisa188ReportResource;
use App\Http\Resources\Panel\V3\ExpiredVisaExtensionReportResource;
use App\Http\Resources\Panel\V3\GoingToYear1BusinessReportResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\ApplyLineup;
use App\Models\BusinessInformation;
use App\Models\BusinessStartOperating;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BusinessInformationReportController extends Controller
{
    protected $feature = 'business-information-report';

    public function index()
    {
        return view('panel.businessInformationReport.index');
    }

    public function store(Request $request)
    {
        $from_date = $request->get('from_date', Carbon::now()->addDays(-90)->format('Y-m-d'));
        $to_date = $request->get('to_date', Carbon::now()->addDays(+90)->format('Y-m-d'));
        $date_type = $request->get('date_type');
        $data = BusinessInformation::Filter($request);


        $BusinessStartOperationDates = [
            'starting_the_first_year_of_business_date',
            'starting_the_second_year_of_business_date'
        ];

        if (!empty($date_type)
            && !empty($from_date)
            && !empty($to_date)) {
            if (in_array($date_type, $BusinessStartOperationDates)) {
                $data = $data->whereHas(
                    'firstBusinessStartOperating',
                    function ($query) use ($date_type, $from_date, $to_date) {
                        return $query->whereBetween($date_type, [$from_date, $to_date]);
                    }
                );
            } else {
                $data = $data->whereBetween($date_type, [$from_date, $to_date]);
            }
        }
        $data = $data->with(['firstBusinessStartOperating']);
        $data = $data->orderBy($request->get('order_by_key', 'id'), $request->get('order_by_value', 'DESC'));
        $data = $data->paginate($request->get('limit', 5));

        return BusinessInformationReportResource::collection($data);
    }
}
