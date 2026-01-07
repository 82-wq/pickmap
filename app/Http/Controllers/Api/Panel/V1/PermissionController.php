<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\PermissionCollection;
use App\Http\Resources\Panel\V1\RoleCollection;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class PermissionController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store']);
//        parent::__construct();
    }

    public function index(User $user)
    {
        $allRoles = (new RoleCollection(Role::orderBy('id', 'ASC')->get()))->userPermission($user->roles->pluck('id')->toArray());
        $allPermission = (new PermissionCollection(Permission::orderBy('id', 'ASC')->get()))->userPermission($user->permissions->pluck('id')->toArray());
        return success_true(["roles"=>$allRoles,"permissions"=>$allPermission]);
    }


    public function store(Request $request, User $user)
    {
        if (auth()->user()->hasRole('superAdmin')) {
            $user->roles()->sync($request->roles);
            $user->permissions()->sync($request->permissions);
            return checkBack("update");
        }else{
            return success_false([["شما اجازه تغییر سطح دسترسی را ندارید با ادمین تماس بگیرید"]]);
        }
    }


}
