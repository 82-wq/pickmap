<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\CountryRequest;
use App\Http\Requests\Panel\PermissionRequest;
use App\Models\Permission;
use App\Models\Role as RoleModel;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Country;
use Illuminate\Routing\Redirector;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Str;


class PermissionController extends Controller
{
    protected $feature = 'permissions';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.permission.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View|Response
     */
    public function create()
    {
//        return view('panel.permission.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param PermissionRequest $request
     * @return RedirectResponse
     */
    public function store(PermissionRequest $request)
    {
        Permission::create(MagicQuery(Permission::columns(), $request, collect(null)))->save();
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return void
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $permission = Permission::where('id', $id)->first();
        return view('panel.permission.form', ['permission' => $permission]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Country $country
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, Permission $permission)
    {
        $permission->update(MagicQuery(Permission::columns(), $request, collect($permission)));
        return checkBack("update");

//        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
//        $permission->update(MagicQuery(RoleModel::columns(), $request, collect($permission)));
//        $permission->permissions()->sync($request->name);
//        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Permission $permission
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector|int
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        $permission->permissions()->sync([]);
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Permission::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Permission::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'           => ($key + 1),
                    'name'         => $value->name,
                    'description'  => '<p title="' . $value->description . '" >' . Str::limit($value->description, 70) . ' </p>',
                    'guard_name'   => $value->guard_name,
                    'action'       => $this->makeButton($value->id, 'permissions', ['destroy', 'edit'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
