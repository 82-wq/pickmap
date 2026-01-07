<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplySummeryResource;
use App\Http\Resources\Panel\V3\ExpiredVisa188ReportResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\ApplyLineup;
use App\Models\BusinessInformation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpiredVisa188ReportController extends Controller
{
    protected $feature = 'expired-visa-188-report';

    public function index()
    {
        return view('panel.expiredVisa188Report.index');
    }

    public function store(Request $request)
    {

        $current_date = Carbon::now()->days(+90);
        $result = BusinessInformation::Filter($request)
            ->where('length_of_stay', "<=", $current_date->format('Y-m-d'))
            ->where('length_of_stay', ">=", Carbon::now()->days(-90)->format('Y-m-d'))
            ->whereHas('apply', function ($query) {
                $query->whereIn('status', ['in_progress', 'pend']);
            })
            ->orderBy('length_of_stay', 'ASC')
            ->select(['id','apply_id','length_of_stay'])
            ->paginate($request->get('limit',5));

        return ExpiredVisa188ReportResource::collection($result);
    }
}
