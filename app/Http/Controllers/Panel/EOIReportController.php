<?php

namespace App\Http\Controllers\Panel;

use App\Exports\ApplyAssessmentExport;
use App\Exports\EOIExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InvitationRequest;
use App\Models\EOI;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EOIReportController extends Controller
{

    protected $feature = 'eoi-report';

    public function index(Request $request)
    {
        if($request->has('export') && $request->get('export') == 'excel'){
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'eoi-report__'.$time.'.xlsx';
            return Excel::download(new EOIExport($request), $name);
        }
        return view('panel.EOIReport.index');
    }
}
