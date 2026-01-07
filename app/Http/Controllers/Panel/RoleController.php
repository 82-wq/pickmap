<?php

namespace App\Http\Controllers\Panel;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\Panel\RoleRequest;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Models\Permission as PermissionModel;
use App\Models\Role as RoleModel;

class RoleController extends Controller
{

    protected $feature = 'roles';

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
            return $this->dataTable($request);
        }
        else {
            return view('panel.role.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('panel.role.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param RoleRequest $request
     *
     * @return Response
     */
    public function store(RoleRequest $request)
    {
        $role = RoleModel::create(MagicQuery(RoleModel::columns(), $request, collect(NULL)));
        $role->permissions()->sync($request->permissions);
        $role->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     * @throws BindingResolutionException
     */
    public function show($id,Request $request)
    {
        if ($id == -1) {
            app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
            $this->setRole();
            $this->setWebPermission();
            return checkBack("store");
        }
        if($request->get('action') == 'duplicate'){
            $dub = $this->duplicate($id);
            app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
            return checkBack("store");
        }
        return back();
    }

    private function duplicate($id){
        $role = Role::query()->where(['id'=>$id])->with(['permissions'])->first();

        //create new role
        $new_role_id = Role::query()->insertGetId([
            'name'=>($role->name . (' copy')),
            'guard_name'=>'web',
            ]);
        if(sizeof($role->permissions) > 0){
            foreach ($role->permissions as $permission) {
                DB::table('role_has_permissions')->insert([
                   'permission_id' => $permission->pivot->permission_id,
                   'role_id' => $new_role_id,
                ]);
            }
        }
        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $role = RoleModel::query()->where('id', $id)->with('permissions')->first();
        return view('panel.role.form', ['role' => $role]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param RoleRequest $request
     * @param RoleModel   $Role
     * @return Response
     */
    public function update(RoleRequest $request, RoleModel $Role)
    {
        $Role->update(MagicQuery(RoleModel::columns(), $request, collect($Role)));
        $Role->permissions()->sync($request->permissions);
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param RoleModel $role
     *
     * @return bool
     */
    public function destroy(RoleModel $role)
    {
        $role->delete();
        return checkBack("destroy");
    }


    public function setWebPermission()
    {
        $actions = ['index','show','report', 'create', 'edit', 'destroy'];
        $permissions = PermissionModel::webPermissions();
        foreach ($permissions as $permission) {
            foreach ($actions as $action) {
                $permissionName = $permission . '.' . $action;
                Permission::findOrCreate($permissionName, 'web');
            }
        }
    }

    public function setRole()
    {
        $roles = PermissionModel::role();
        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }
    }


    public function dataTable($request)
    {
        $q = RoleModel::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = RoleModel::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])
            ->withCount('users')
            ->orderBy($a['order'], $a['dir'])->get();
//        return $all;
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $duplicate = '<a class="action-icon btn-edit" href="' . route('roles.show', $value->id) . '?action=duplicate" title="duplicate" ><i class="ti-layers"></i></a>';

                $data[] = [
                    'id'         => ($key + 1),
                    'name'       => $value->name,
                    'guard_name' => $value->guard_name,
                    'user_count' => $value->users_count,
                    'action'     => $duplicate . $this->makeButton($value->id, 'roles', ['edit', 'destroy'])
                ];

            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
