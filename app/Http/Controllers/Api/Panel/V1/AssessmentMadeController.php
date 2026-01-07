<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\AssessmentMade\AssessmentMadeStoreRequest;
use App\Http\Requests\Api\Panel\V1\AssessmentMade\AssessmentMadeUpdateRequest;
use App\Http\Resources\Panel\V1\UserAssessmentMadeResource;
use App\Models\User;
use App\Models\UserAssessmentMade;
use Illuminate\Support\Facades\Request;

class AssessmentMadeController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index']);
        parent::__construct();
    }

    public function index(Request $request,User $user)
    {
        $data = UserAssessmentMade::query()->where('user_id',$user->id)->get();
        return UserAssessmentMadeResource::collection($data);
    }

    public function show(User $user,$id)
    {
        $data = UserAssessmentMade::query()->where('id',$id)->with(['user'])->first();
        return success_true($data);
    }

    public function store(AssessmentMadeStoreRequest $AssessmentMadeStoreRequest)
    {

        $user_assessment_made = UserAssessmentMade::create(MagicQuery(UserAssessmentMade::columns(), collect($AssessmentMadeStoreRequest->validated()), collect([])));
        $user_assessment_made->refresh();
        return new UserAssessmentMadeResource($user_assessment_made);
    }

    public function update (AssessmentMadeUpdateRequest $request)
    {
        $user_assessment = UserAssessmentMade::query()->findOrFail($request->id);
        $user_assessment->update(MagicQuery(UserAssessmentMade::columns(), collect($request->validated()), collect([$request])));
        $user_assessment->refresh();
        return new UserAssessmentMadeResource($user_assessment);
    }

    public function destroy($UserId,$id)
    {
        $delete = UserAssessmentMade::query()->where('id',$id)->first()->delete();
        return success_true($delete);
    }

}
