<?php

namespace App\Http\Controllers\Api\Application\V3;


use App\Http\Requests\Api\Application\V3\UserAssessment\IndexRequest;
use App\Http\Requests\Api\Application\V3\UserAssessment\ShowRequest;
use App\Http\Requests\Api\Application\V3\UserAssessment\StoreRequest;
use App\Http\Requests\Api\Application\V3\UserAssessment\UpdateRequest;
use App\Http\Resources\Application\V3\UserAssessmentResource;
use App\Models\User;
use App\Models\UserAssessment;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;


class UserAssessmentController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    public function index(IndexRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        return UserAssessmentResource::collection($user->assessments);
    }

    public function show(ShowRequest $request) {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $userAssessments = UserAssessment::query()->with('userMedias')->findOrFail($request->id);
        return success_true(new UserAssessmentResource($userAssessments));
    }

    public function store(StoreRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $user_assessment = UserAssessment::create(MagicQuery(UserAssessment::columns(), collect($request->validated()), collect([])));
        $user_assessment->refresh();
        return success_true(new UserAssessmentResource($user_assessment),__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $user_assessment = UserAssessment::query()->findOrFail($request->id);
        $user_assessment->update(MagicQuery(UserAssessment::columns(), collect($request->validated()), collect([$request])));
        $user_assessment->refresh();
        return success_true(new UserAssessmentResource($user_assessment),__('updated successfully'));
    }

}
