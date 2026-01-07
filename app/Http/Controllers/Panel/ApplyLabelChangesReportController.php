<?php

namespace App\Http\Controllers\Panel;

use App\Constants\OperatorReportConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\Apply;
use App\Models\ApplyLabelChanges;
use App\Models\ApplyLabelDuration;
use App\Models\ApplyLineup;
use App\Models\Label;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApplyLabelChangesReportController extends Controller
{

    protected $feature = 'applies';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return view('panel.applyLabelChangesReport.index');
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable(Request $request)
    {
        $q = ApplyLabelDuration::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = ApplyLabelDuration::WhereLike($request->search['value']);
        }
        if($request->has('created_at_from')
           && !empty($request->get('created_at_from'))
           && $request->has('created_at_to')
           && !empty($request->get('created_at_to')) ){
            $q = $q->whereBetween('created_at', [$request->get('created_at_from'), $request->get('created_at_to')]);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])
            ->limit($a['limit'])
            ->with(['apply','operator','label'])->orderBy($a['order'], $a['dir'])->orderBy('label_id','ASC')->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
//                    'operator' => $value->operator->full_name,
                    'apply' => $this->applyButton($value->apply,$value->apply->user->full_name,'apply'),
                    'visa' => $value->apply->visa->full_name,
                    'operator_id' => $value->operator->full_name,
                    'is_active' => $value->is_active,
                    'label' => $this->makeLabelSpan($value->label) . ($value->is_active == 1 ? "<span class='badge badge-success bg-success'>فعال</span>" : ''),
                    'created_at' => '<span class="d-block text-center fw-bold">'.$value->show_created_at.'</span>' . '<span class="d-block text-center">'.$value->show_created_at_jalali.'</span>',
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
