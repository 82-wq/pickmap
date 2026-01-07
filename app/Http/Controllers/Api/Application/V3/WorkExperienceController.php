<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\WorkExperience\IndexRequest;
use App\Http\Requests\Api\Application\V3\WorkExperience\ShowRequest;
use App\Http\Requests\Api\Application\V3\WorkExperience\StoreRequest;
use App\Http\Requests\Api\Application\V3\WorkExperience\UpdateRequest;
use App\Http\Resources\Application\V3\WorkExperienceResource;
use App\Models\User;
use App\Models\WorkExperience;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class WorkExperienceController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(IndexRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        if ($request->has('type') && $request->type == 'scenario') {
            return WorkExperienceResource::collection($user->workExperiencesScenario);
        }else{
            return WorkExperienceResource::collection($user->workExperiences);
        }
    }

    public function store(StoreRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // store by $request->validated()
        $workExperience = WorkExperience::create(MagicQuery(WorkExperience::columns(), collect($request->validated()), collect()));
        $workExperience->refresh();
        return success_true(new WorkExperienceResource($workExperience),__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // update by $request->validated()
        $workExperience = WorkExperience::findOrFail($request->id);
        $workExperience->update(MagicQuery(WorkExperience::columns(), collect($request->validated()), collect($workExperience)));
        $workExperience->refresh();
        return success_true(new WorkExperienceResource($workExperience),__('updated successfully'));
    }

    public function show (ShowRequest $request) {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        $workExperience = WorkExperience::with(['userMedias', 'templates'])->findOrFail($request->id);
        return success_true(new WorkExperienceResource($workExperience),__('updated successfully'));
    }

}
