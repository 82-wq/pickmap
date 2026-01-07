<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Carbon\Carbon;

class FieldSelectionReportController extends Controller
{
    protected $feature = 'field-selection-report';

    public function index(Request $request)
    {
        $admissionQuery = Admission::query();


        if ($admissionQuery) {
            $admissionUsers = $admissionQuery->select('user_id')->groupBy('user_id')->with('user')->get()->pluck('user.full_name', 'user.id');
            $officerIds = $admissionQuery->select('officer_id')->groupBy('officer_id')->with('officer')->get()->pluck('officer.full_name', 'officer.id');
            $officerIds = array_filter($officerIds->toArray());
            $termIds = Admission::select('start_term')->groupBy('start_term')->get()->pluck('start_term')->toArray();
            $subAgent = Admission::select('sub_agent')->groupBy('sub_agent')->get()->pluck('sub_agent')->toArray();
            $agent = Admission::select('agent')->groupBy('agent')->get()->pluck('agent')->toArray();
            $years = Admission::select('start_term_year')->groupBy('start_term_year')->get()->pluck('start_term_year')->toArray();
            $type = Admission::select('type')->groupBy('type')->get()->pluck('type')->toArray();
        }

        return view('panel.fieldSelectionReportController.index',
            compact('admissionUsers', 'officerIds', 'termIds', 'years', 'type', 'agent', 'subAgent'));
    }

    public function dataTable(Request $request)
    {
        $q = Admission::query()->latest()
            ->with([
                'user:id,first_name,last_name,birth_date,relation_state,children_number',
                'apply',
                'visa',
                'institute',
                'campus']);

        $searchValue = $request->search['value'];
        $a = collect(AjaxParam($request));

        if ($request->country_id)
            $q->where('country_id', $request->country_id);

        if ($request->institute)
            $q->where('institute', $request->institute);

        if ($request->user_id)
            $q->where('user_id', $request->user_id);

        if ($request->officer_id)
            $q->where('officer_id', $request->officer_id);

        if ($request->campus_id)
            $q->where('campus_id', $request->campus_id);

        if ($request->start_term)
            $q->where('start_term', $request->start_term);

        if ($request->start_term_year)
            $q->where('start_term_year', $request->start_term_year);

        if ($request->type)
            $q->where('type', $request->type);

        if ($request->agent)
            $q->where('agent', $request->agent);

        if ($request->sub_agent)
            $q->where('sub_agent', $request->sub_agent);

        if ($request->date_type && $request->from_date)
            $q->where($request->date_type, '>=', new Carbon($request->from_date));

        if ($request->date_type && $request->to_date)
            $q->where($request->date_type, '<=', new Carbon($request->to_date));

        if ($searchValue)
            $q->where('course', 'LIKE', '%' . $searchValue . '%');

        if ($request->offer_status)
            $q->where('offer_status', $request->offer_status);


        $total = $q->count();

        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $institute = $value->institute()->first();
                $course = "<span class='d-block text-muted text-center'>" . $value->type . "</span>";
                $course .= "<span class='d-block text-center'>" . mb_substr($value->course, 0, 50) . "</span>";
                $yearStart = "<span class='d-block text-muted text-center'>" . $value->start_term_year . "</span>";
                $yearStart .= "<span class='d-block text-center'>" . $value->start_term . "</span>";

                $clientAge = "<span class='d-block text-muted text-center'>" . ($value->user ? ($value->user->relation_state ? __($value->user->relation_state) : '') : '') . "</span>";
                $clientAge .= "<span class='d-block text-center'>" . ($value->user ? ($value->user->show_age ?: '') : '') . "</span>";

                $offer_status = "<span class='badge bg-soft-primary text-primary px-2 py-2 rounded-pill'>" . ($value->offer_status ? __($value->offer_status) : "") . "</span>";

                $lng = '';
                if (!empty($value->user) && !empty($value->user->languageCertificates)) {
                    foreach ($value->user->languageCertificates as $lngItem) {
                        $class = ' bg-soft-secondary text-secondary ';
                        if ($lngItem->certificate_expired_at) {
                            $certificate_expired_at = Carbon::parse($lngItem->certificate_expired_at)->format('Ymd');
                            $now = Carbon::now()->format('Ymd');
                            if($certificate_expired_at >= $now){
                                $class = ' bg-soft-danger text-danger ';
                            }elseif ($certificate_expired_at < $now){
                                $class = ' bg-soft-success text-success ';
                            }
                        }
                        $lng .= "<span class='badge px-2 py-1 rounded-pill me-1 ".$class." '>" . ($lngItem->type ? __($lngItem->type) : "") . "</span>";
                    }
                }


                $data[] = [
                    'id' => ($key + 1),
                    '$value' => $value->user->languageCertificates,
                    'full_name' => $value->user ? $value->user->full_name : '',
                    'campus_name' => $value->campus ? $value->campus->name : '',
                    'visa_name' => $value->visa ? $value->visa->name : '',
                    'institute_name' => !empty($institute) ? $institute->name : '',
                    'yearStart' => $yearStart,
                    'clientAge' => $clientAge,
                    'children_number' => $value->user
                        ? ($value->user->children_number
                            ? $value->user->children_number
                            : 0)
                        : '',

                    'offer_status' => $offer_status,
                    'course' => $course,
                    'lng' => $lng,
                    'action' => "<a class='action-icon' href='javascript:void(0);' data-id='" . $value->id . "' data-bs-toggle='modal' data-bs-target='#fieldSelectionReportModalINFO'><i class='ti-info-alt'></i></a>",
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


}
