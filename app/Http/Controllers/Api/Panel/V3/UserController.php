<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\RoleConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserShowResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Http\Resources\Panel\V3\UserSummeryResource;
use App\Models\User;
use Illuminate\Http\Request;


class UserController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $users = User::Filter($request);
        if (!empty($request->get('search')))
            $users = User::WhereLike($request->get('search'));
        $users = $users->with(['applies']);
        if (!empty($request->get('list')) && $request->get('list') == 1) {
            $users = $users->get();
        } else {
            $users = $users->paginate($request->get("limit", 10));
        }
        return success_true(UserResource::collection($users));
    }

    public function show($id, Request $request)
    {
        $user = User::query()->where(['id' => $id])->firstOrFail();
        return success_true(new UserShowResource($user));
    }


    public function operatorlist(Request $request)
    {
        // check user roles are operators
        $userRoles = auth()->user()->roles->pluck('name')->toArray();
        if (!count(array_intersect($userRoles, RoleConstant::OPERATORS_ROLES))) {
            return response()->json(['error' => 'Not authorized.'], 403);
        }

        $request->merge(['guard' => 'operators']);
        $users = User::Filter($request);
        if (!empty($request->search)) {
            $users = User::WhereLike($request->search);
        }

        $users = $users->get();
        return success_true(UserSummeryResource::collection($users));
    }
}
