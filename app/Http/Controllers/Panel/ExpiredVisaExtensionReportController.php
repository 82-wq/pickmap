<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplySummeryResource;
use App\Http\Resources\Panel\V3\ExpiredVisa188ReportResource;
use App\Http\Resources\Panel\V3\ExpiredVisaExtensionReportResource;
use App\Http\Resources\Panel\V3\GoingToYear1BusinessReportResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\ApplyLineup;
use App\Models\BusinessInformation;
use App\Models\BusinessStartOperating;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpiredVisaExtensionReportController extends Controller
{
    protected $feature = 'expired-visa-extension-report';

    public function index()
    {
        return view('panel.expiredVisaExtensionReport.index');
    }

    public function store(Request $request)
    {

        $current_date = Carbon::now()->days(+90)->format('Y-m-d');
        $result = BusinessInformation::Filter($request);

        $result = $result->where('visa_188_ext_visa_expiry_date', "<=", $current_date);

        $result = $result->orderBy('visa_188_ext_visa_expiry_date', 'ASC')
            ->paginate($request->get('limit', 5));

        return ExpiredVisaExtensionReportResource::collection($result);
    }
}
