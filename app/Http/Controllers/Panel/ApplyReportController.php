<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\Apply;
use App\Models\ApplyLineup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApplyReportController extends Controller
{

    protected $feature = 'applyreport';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->datatable($request);
        } else {
            return view('panel.applyReport.index');
        }
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Apply::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Apply::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with([
            'user',
            'visa',
            'operator',
            'label'
        ])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();

        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'apply_id' => $this->applyButton($value, $value->user->full_name, 'apply'),
                    'visa_id' => $value->visa->full_name,
                    'operator_id' => !empty($value->operator) ? $value->operator->full_name : '',
                    'label_id' => $this->makeFullLabelSpan($value->label),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


}
