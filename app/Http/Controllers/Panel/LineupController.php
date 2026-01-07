<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Apply;
use App\Models\Lineup;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class LineupController extends Controller
{
    protected $feature = 'lineups';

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
            return view('panel.lineup.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View|Response
     */
    public function create()
    {
        return view('panel.lineup.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $lineup = Lineup::create(MagicQuery(Lineup::columns(), $request, collect(null)));
        $lineup->visas()->sync($request->visa_id);
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Builder|Model|object|void
     */
    public function show($id)
    {
        $lineup = Lineup::where(['id' => $id])->first();
        return $lineup;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function edit($id)
    {
        $lineup = Lineup::where(['id' => $id])->with('visas')->first();
        return view('panel.lineup.form', ['lineup' => $lineup]);
    }

    /**
     *
     * @param Request $request
     * @param Lineup $lineup
     *
     * @return RedirectResponse
     */
    public function update(Request $request, Lineup $lineup)
    {
        $lineup = Lineup::where(['id' => $lineup->id])->first();
        $lineup->update(MagicQuery(Lineup::columns(), $request, collect($lineup)));
        $lineup->visas()->sync($request->visa_id);
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy($id)
    {
        Lineup::where('id', $id)->first()->delete();
        return checkBack("destroy");
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function listJson(Request $request)
    {
        $applyId = $request->apply_id;
        if ($applyId) {
            $apply = Apply::where('id', $applyId)->first();
            $visaId = $apply->visa_id;

            if (!empty($request->search)) {
                $lineup = Lineup::WhereLike($request->search);
            }else{
                $lineup = Lineup::query();
            }
            $lineup = $lineup->whereHas('visas', function (Builder $query) use ($visaId) {
                $query->where('visa_id', $visaId);
            })->with([
                'apply' => function ($query) use ($applyId) {
                    $query->where('apply_id', $applyId);
                }
            ])->orderBy('name')->get();
        } else {
            $lineup = Lineup::query();
            if (!empty($request->get['search'])) {
                $lineup = Lineup::WhereLike($request->get['search']);
            }
            $lineup = $lineup->orderBy('name', 'ASC')->get();
        }

        $result = [];
        foreach ($lineup as $value) {
            $status = !empty($value->apply->id) ? __('Previously registered') : '';
            $class = !empty($value->apply->id) ? 'text-success' : '';
            $show_date = !empty($value->apply->id) ? $value->apply->show_date : '';
            $result[] = [
                'id' => $value->id,
                'full_name' => $value->full_name,
                'show_date' => $show_date,
                'status' => $status,
                'class' => $class
            ];
        }

        return success_true($result);
    }



    /**
     * @param Request $request
     *
     * @return Builder|Model|object|null
     */
    public function infoJson(Request $request)
    {
        return Lineup::Filter($request)->first();
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Lineup::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Lineup::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->withCount('apply')->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'name' => $value->full_name,
                    'visas' => $this->checkVisaName($value),
                    'apply_count' => $value->apply_count,
                    'action' => $this->showModalButton($value->id, 'showLineupModal', 'lineups.show') . $this->makeButton($value->id, 'lineups', ['edit', 'destroy']),
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function checkVisaName($value)
    {
        return $value->visas()->pluck('name');
    }

}
