<?php

namespace App\Http\Controllers\Api\Application\V3;


use App\Http\Requests\Api\Application\V3\UserMilitary\IndexRequest;
use App\Http\Requests\Api\Application\V3\UserMilitary\StoreRequest;
use App\Http\Resources\Application\V3\UserMilitaryResource;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserMilitaryController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(IndexRequest $request){
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);


        $user->load(['userMilitary.userMedias']);
        return empty($user->userMilitary) ? success_true([
            'status' => null
        ]) : UserMilitaryResource::make($user->userMilitary);
    }

    public function store(StoreRequest $request)
    {

        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $validated = $request->validated();
        if (!empty($user->userMilitary)) {
            $validated['id'] = $user->userMilitary->id;
        }

        $user->userMilitary()->upsert($validated, 'id');
        $user->refresh();
        return empty($user->userMilitary) ? success_true(null) : UserMilitaryResource::make($user->userMilitary);
    }

}
