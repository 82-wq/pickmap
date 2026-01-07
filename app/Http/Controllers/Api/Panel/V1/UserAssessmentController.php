<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\UserAssessmentDeleteRequest;
use App\Http\Requests\Api\Panel\V1\UserAssessmentIndexRequest;
use App\Http\Requests\Api\Panel\V1\UserAssessmentStoreRequest;
use App\Http\Requests\Api\Panel\V1\UserAssessmentUpdateRequest;
use App\Http\Resources\Panel\V1\UserAssessmentResource;
use App\Models\UserAssessment;


class UserAssessmentController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy', 'index']);
        $this->middleware(["permission:$this->feature.index"])->only(['index']);
        $this->middleware(["permission:$this->feature.show"])->only(['show']);
        $this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
        $this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }


    public function index(UserAssessmentIndexRequest $request)
    {
        $list = UserAssessment::query()
            ->where('user_id', $request->user_id)
            ->with(['userMedias','userMediasArchive'])->get();
        return UserAssessmentResource::collection($list);
    }

    public function store(UserAssessmentStoreRequest $request)
    {
        $user_assessment = UserAssessment::create(MagicQuery(UserAssessment::columns(), collect($request->validated()), collect([])));
        $user_assessment->refresh();
        return new UserAssessmentResource($user_assessment);
    }

    public function update(UserAssessmentUpdateRequest $request)
    {
        $user_assessment = UserAssessment::query()->findOrFail($request->id);
        $user_assessment->update(MagicQuery(UserAssessment::columns(), collect($request->validated()), collect([$request])));
        $user_assessment->refresh();
        return new UserAssessmentResource($user_assessment);
    }

    public function destroy(UserAssessmentDeleteRequest $request)
    {
        $user_assessment = UserAssessment::query()->findOrFail($request->id);
        $user_assessment->delete();
        return success_true(null, __('deleted successfully'));
    }
}
