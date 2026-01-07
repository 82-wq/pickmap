<?php

namespace App\Http\Controllers\Panel;

use App\Exports\AddmissionReportExport;
use App\Exports\InvitationsReportExport;
use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class AdmissionReportController extends Controller
{
    protected $feature = 'admission-report';

    public function index(Request $request)
    {
        if($request->has('export') && $request->get('export') == 'excel'){
            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
            $name = 'addmission-report__'.$time.'.xlsx';
            return Excel::download(new AddmissionReportExport($request), $name);
        }
        $admissionQuery = Admission::query();


        if ($admissionQuery)
        {
            $admissionUsers = $admissionQuery->select('user_id')->groupBy('user_id')->with('user')->get()->pluck('user.full_name','user.id');
            $officerIds     = $admissionQuery->select('officer_id')->groupBy('officer_id')->with('officer')->get()->pluck('officer.full_name','officer.id');
            $officerIds     = array_filter($officerIds->toArray());
            $termIds        = Admission::select('start_term')->groupBy('start_term')->get()->pluck('start_term')->toArray();
            $subAgent       = Admission::select('sub_agent')->groupBy('sub_agent')->get()->pluck('sub_agent')->toArray();
            $agent          = Admission::select('agent')->groupBy('agent')->get()->pluck('agent')->toArray();
            $years          = Admission::select('start_term_year')->groupBy('start_term_year')->get()->pluck('start_term_year')->toArray();
            $type           = Admission::select('type')->groupBy('type')->get()->pluck('type')->toArray();
        }

        return view('panel.admissionReport.index',
            compact('admissionUsers','officerIds','termIds','years','type','agent','subAgent'));
    }

    public function dataTable(Request $request)
    {
        $q = Admission::query()
            ->latest()
            ->with(['user:id,first_name,last_name','apply','visa','institute','campus']);
        $searchValue = $request->search['value'];
        $a = collect(AjaxParam($request));

        if ($request->country_id)
            $q->where('country_id',$request->country_id);

        if ($request->institute)
            $q->where('institute',$request->institute);

        if ($request->user_id)
            $q->where('user_id',$request->user_id);

        if ($request->officer_id)
            $q->where('officer_id',$request->officer_id);

        if ($request->campus_id)
            $q->where('campus_id',$request->campus_id);

        if ($request->start_term)
            $q->where('start_term',$request->start_term);

        if ($request->start_term_year)
            $q->where('start_term_year',$request->start_term_year);

        if ($request->followup_status)
            $q->where('followup_status',$request->followup_status);

        if ($request->type)
            $q->where('type',$request->type);

        if ($request->offer_status)
            $q->where('offer_status',$request->offer_status);

        if ($request->agent)
            $q->where('agent',$request->agent);

        if ($request->sub_agent)
            $q->where('sub_agent',$request->sub_agent);

        if ($request->date_type && $request->from_date)
            $q->where($request->date_type,'>=',new Carbon($request->from_date));

        if ($request->date_type && $request->to_date)
            $q->where($request->date_type,'<=',new Carbon($request->to_date));

        if ($searchValue)
            $q->where('course','LIKE','%'.$searchValue.'%');


        $total = $q->count();

        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $institute  = $value->institute()->first();
                $data[] = [
                    'id'     => ($key + 1),
                    'full_name'=> $value->user ? $value->user->full_name : '',
                    'campus_name' => $value->campus ? $value->campus->name : '',
                    'visa_name'   => $value->visa ? $value->visa->name : '',
                    'agent'   => $value->agent ? $value->agent : '',
                    'institute_name' => !empty($institute) ? $institute->name : '',
                    'start_term'       => $value->start_term ?: '' ,
                    'start_term_year'  => $value->start_term_year ?: '' ,

                    'date_receipt_coe' => $value->show_date_receipt_coe ?: '',
                    'deletion_and_addition_date' => $value->show_deletion_and_addition_date ?: '',
                    'date_sent_to_agent' => $value->show_date_sent_to_agent ?: '',
                    'application_registration_date' => $value->show_application_registration_date ?: '',
                    'date_of_receiving_the_first_result'  => $value->show_date_of_receiving_the_first_result ?: '',
                    'date_of_receiving_the_result'  => $value->show_date_of_receiving_the_result ?: '',
                    'date_of_meeting_final_course'  => $value->show_date_of_meeting_final_course ?: '',
                    'date_of_visa_lodgement'  => $value->show_date_of_visa_lodgement ?: '',
                    'date_of_visa_grant'  => $value->show_date_of_visa_grant ?: '',

                    'course' => mb_substr($value->course,0,50),
                    'action' => $this->showModalButton($value->id, 'showAdmissionReportModal', 'admission.show'),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    public function show(Request $request)
    {
        $apply_id = $request->get('apply_id');
        $list = Admission::query()->where(['apply_id'=>$apply_id])->with(['officer','campus'])->orderBy('application_registration_date','ASC')->get();
        return success_true($list);
    }
}
