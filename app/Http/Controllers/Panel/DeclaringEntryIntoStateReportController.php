<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplySummeryResource;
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

class DeclaringEntryIntoStateReportController extends Controller
{
    protected $feature = 'declaring-entry-into-state-report';

    public function index()
    {
        return view('panel.declaringEntryIntoStateReport.index');
    }

    public function store(Request $request)
    {

        $current_date = Carbon::now()->days(+90)->format('Y-m-d');
        $result = BusinessInformation::Filter($request);

        $result = $result->where('first_arrival_to_state', "<=", $current_date);

        $result = $result->orderBy('first_arrival_to_state', 'ASC')
            ->paginate($request->get('limit', 5));

        return DeclaringEntryIntoStateReportResource::collection($result);
    }
}
