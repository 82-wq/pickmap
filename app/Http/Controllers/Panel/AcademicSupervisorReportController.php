<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InvitationRequest;
use App\Models\EOI;
use App\Models\Invitation;
use Illuminate\Http\Request;

class AcademicSupervisorReportController extends Controller
{

    protected $feature = 'student-visa-supervisor-report';

    public function index(Request $request)
    {
        return view('panel.academicSupervisorReport.index');
    }
}
