<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\UserAssessmentMade;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Carbon\Carbon;

class AssessmentMadeReportController extends Controller
{
    protected $feature = 'assessments-made-report';

    public function index(Request $request)
    {
        return view('panel.assessmentMadeReport.assessmentMadeReportIndex',[]);
    }

    public function dataTable(Request $request)
    {
        $q = UserAssessmentMade::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = UserAssessmentMade::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with(['user'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'full_name' => $value->user->full_name,
                    'assessment_result' => __($value->assessment_result),
                    'final_course_code' => $value->final_course_code,
                    'date_received' => $value->show_date_received,
                    'description' => shortText($value->description,60),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
