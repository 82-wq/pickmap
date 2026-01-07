<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplySummeryResource;
use App\Http\Resources\Panel\V3\ExpiredVisa188ReportResource;
use App\Http\Resources\Panel\V3\GoingToYear1BusinessReportResource;
use App\Http\Resources\Panel\V3\GoingToYear2BusinessReportResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\ApplyLineup;
use App\Models\BusinessInformation;
use App\Models\BusinessStartOperating;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GoingToYear2BusinessReportController extends Controller
{
    protected $feature = 'going-to-year-2-business-report';

    public function index()
    {
        return view('panel.goingToYear2BusinessReport.index');
    }

    public function store(Request $request)
    {

        $current_date = Carbon::now()->days(-90)->format('Y-m-d');
        $result = BusinessStartOperating::query();

        $result = $result->where('starting_the_second_year_of_business_date', "<=", $current_date);

        if ($request->has('user_id') && !empty($request->user_id)) {
            $result = $result->whereHas('businessInformation', function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            });
        }
        $result = $result->orderBy('starting_the_second_year_of_business_date', 'ASC')->paginate($request->get('limit', 5));

        return GoingToYear2BusinessReportResource::collection($result);
    }
}
