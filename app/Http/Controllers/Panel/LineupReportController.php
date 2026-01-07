<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ApplyLineupRequest;
use App\Models\Apply;
use App\Models\ApplyLineup;
use App\Models\Lineup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use function Clue\StreamFilter\fun;

class LineupReportController extends Controller
{

    protected $feature = 'lineupreport';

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
        }
        else {
            return view('panel.lineupReport.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ApplyLineupRequest $request
     *
     * @return Response
     */
    public function store(ApplyLineupRequest $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Builder[]|Collection|Response
     */
    public function show($id, Request $request)
    {
        if ($request->ajax()) {
            return ApplyLineup::where('id', $id)->with(['apply', 'lineup', 'bells'])->first();
        }
        else {
            return view('panel.lineupReport.index');
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return void
     */
    public function update(Request $request, $id)
    {
        return $id;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return int
     */
    public function destroy($id)
    {
        $ApplyLineup = ApplyLineup::findOrFail($id);
        $ApplyLineup->bells()->delete();
        $ApplyLineup->delete();
        return checkBack("destroy");
    }

    public function listJsonFilterByCategoryId(Request $request)
    {
        $categoryId = $request->category_id;
        $lineup = Lineup::Filter($request);
        if($request->has('search') && !empty($request->get('search'))){
            $lineup = Lineup::WhereLike($request->get('search'));
        }
        $lineup = $lineup->orderBy('name', 'ASC')->get();

        $result = [];
        foreach ($lineup as $value) {
            $result[] = [
                'id' => $value->id,
                'full_name' => $value->full_name,
            ];
        }

        return success_true($result);
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = ApplyLineup::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = ApplyLineup::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with([
            'apply' => function ($q) {
                $q->with(['package','operator']);
            },
            'lineup'
        ])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'          => ($key + 1),
                    'category_id' => !empty($value->lineup->category) ? $value->lineup->category->full_name : '',
                    'apply_id'    => $this->applyButton($value->apply, $value->apply->user->full_name, 'applyLineup'),
                    'operator_id' => $value->apply->operator ? $value->apply->operator->full_name : '---',
                    'lineup_id'   => $value->lineup->full_name,
                    'date'        => $value->show_date,
                    'visa'        => $value->apply->visa->full_name,
                    'package'     => !empty($value->apply->package)
                        ? '<span class="badge badge-soft-info fw-bolder my-0 px-2 py-1 align-center font-12 text-primary">'.$value->apply->package->fa_name.'</span>'
                        : '---',
//                    'operator'    => !empty($value->apply->operator) ? $value->apply->operator->full_name : '---',
                    'action'      => $this->showModalButton($value->id, 'showApplyLineupModal', 'applylineup.show')
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
