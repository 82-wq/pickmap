<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\UserCurrentLocation\StoreRequest;
use App\Http\Resources\Application\V3\UserCurrentLocation\UserCurrentLocationResource;
use App\Models\User;
use App\Models\UserCurrentLocation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class UserCurrentLocationController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function store(StoreRequest $request)
    {
        UserCurrentLocation::query()->where(['user_id'=>$request->get('user_id')])->delete();
        $date = UserCurrentLocation::create(MagicQuery(UserCurrentLocation::columns(), collect($request->validated()), collect([])));
        $date->refresh();
        return success_true(new UserCurrentLocationResource($date),__('created successfully'));
    }

}
