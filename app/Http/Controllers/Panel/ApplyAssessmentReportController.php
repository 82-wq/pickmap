<?php

namespace App\Http\Controllers\Panel;

use App\Exports\ApplyAssessmentExport;
use App\Exports\ApplyContractExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InvitationRequest;
use App\Models\EOI;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ApplyAssessmentReportController extends Controller
{

    protected $feature = 'apply-assessments-report';

    public function index(Request $request)
    {
        if($request->has('export') && $request->get('export') == 'excel'){
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'apply-assessments-report__'.$time.'.xlsx';
            return Excel::download(new ApplyAssessmentExport($request), $name);
        }
        return view('panel.ApplyAssessmentReport.index');
    }
}
