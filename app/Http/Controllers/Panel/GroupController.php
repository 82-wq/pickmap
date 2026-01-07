<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GroupRequest;
use App\Models\Country;
use App\Models\Group;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class GroupController extends Controller
{
    protected $feature = 'groups';

    /**
     * Display a listing of the resource.
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.group.index');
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
    public function store(GroupRequest $request)
    {
        $group = Group::create(MagicQuery(Group::columns(), $request, collect(null)));
        $group->visas()->sync($request->visa_id);
        $group->save();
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
        $group = Group::where(['id' => $id])->with(['visas'])->first();
        return view('panel.group.show',['group'=>$group]);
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
    public function update(GroupRequest $request, $id)
    {
        $group = Group::query()->where(['id'=>$id])->first();
        $group->update(MagicQuery(Group::columns(), $request, collect($group)));
        $group->visas()->sync($request->visa_id);
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function destroy(Group $group)
    {
//        $group->visas()->detach();
//        $group->delete();
//        return checkBack("destroy");
    }

    public function listJson(Request $request)
    {
        $group = Group::Filter($request)->get();
        return success_true($group);
    }


    public function infoJson(Request $request)
    {
        $group = Group::where(['id' => $request->get('id')])->with(['visas'])->withCount(['structureClients','structureAdmins'])->first();
        return success_true($group);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Group::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Group::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->with(['visas'])->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'      => ($key + 1),
                    'name'    => $value->name,
                    'en_name' => $value->en_name,
                    'visas'   => $value->visas->pluck('full_name'),
                    'action'  => $this->showModalButton($value->id, "formGroupModal", 'groups.edit', null, 'ti-write') . $this->makeButton($value->id, 'groups', ['show','destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
