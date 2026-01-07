<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\MissionRequest;
use App\Models\Mission;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class MissionController extends Controller
{
    protected $feature = 'missions';

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.mission.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function store(MissionRequest $request)
    {
        $mission = Mission::create(MagicQuery(Mission::columns(), $request, collect(null)));
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        $mission = Mission::where(['id' => $id])->withCount(['structureClients', 'structureAdmin'])->first();
        return success_true($mission);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(MissionRequest $request, $id)
    {
        $mission = Mission::query()->where(['id' => $id])->first();
        $mission->update(MagicQuery(Mission::columns(), $request, collect($mission)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function destroy(Mission $mission)
    {
        $mission->delete();
        return checkBack("destroy");
    }

    public function listJson(Request $request)
    {
        $missions = Mission::Filter($request);
        $missions = Mission::WhereLike($request->get('search'));
        $missions = $missions->get(['id', 'name', 'en_name']);
        return success_true($missions);
    }


    public function infoJson(Request $request)
    {
        $mission = Mission::where(['id' => $request->get('id')])->withCount([
            'structureClients',
            'structureAdmin'
        ])->first();
        return success_true($mission);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Mission::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Mission::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->withCount(['structureClients'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'      => ($key + 1),
                    'name'    => $value->name,
                    'en_name' => $value->en_name,
                    'structureClients' => $value->structureClients->count(),
                    'is_head' => $this->makeSpan( $value->is_head ? 'yes' : 'no'),
                    'action'  => $this->showModalButton($value->id, "formMissionModal", 'missions.edit', null, 'ti-write') . $this->makeButton($value->id, 'missions', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
