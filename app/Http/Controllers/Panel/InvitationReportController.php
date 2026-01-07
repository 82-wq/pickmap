<?php

namespace App\Http\Controllers\Panel;

use App\Exports\EOIExport;
use App\Exports\InvitationsReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InvitationRequest;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InvitationReportController extends Controller
{

    protected $feature = 'invitations-report';

    public function index(Request $request)
    {
        if($request->has('export') && $request->get('export') == 'excel'){
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'invitations-report__'.$time.'.xlsx';
            return Excel::download(new InvitationsReportExport($request), $name);
        }
        return view('panel.invitationReport.index');
    }

}
