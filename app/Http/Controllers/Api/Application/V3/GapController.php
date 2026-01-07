<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Gap\IndexRequest;
use App\Http\Requests\Api\Application\V3\Gap\ShowRequest;
use App\Http\Resources\Application\V3\GapResource;
use App\Models\Gap;
use App\Models\User;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class GapController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(IndexRequest $request){
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        return GapResource::collection($user->gaps);
    }

    public function show(ShowRequest $request){
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $gap = Gap::query()->with('userMedias')->findOrFail($request->id);

        return GapResource::make($gap);
    }


}
