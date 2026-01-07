<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\ApplyAssessmentWorkExperienceScore\UpdateRequest;
use App\Http\Requests\Api\Panel\V3\ApplyAssessmentWorkExperienceScore\StoreRequest;
use App\Http\Resources\Panel\V3\ApplyAssessmentResource;
use App\Http\Resources\Panel\V3\ApplyAssessmentWorkExperienceScoreResource;
use App\Models\ApplyAssessment;
use App\Models\ApplyAssessmentWorkExperienceScore;
use Illuminate\Http\Request;


class ApplyAssessmentWorkExperienceScoreController extends Controller
{

    protected $feature = 'apply-assessment';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function store(StoreRequest $storeRequest)
    {
        $data = ApplyAssessmentWorkExperienceScore::create(MagicQuery(ApplyAssessmentWorkExperienceScore::columns(), collect($storeRequest->validated()), collect([])));
        $data->refresh();
        return success_true(new ApplyAssessmentWorkExperienceScoreResource($data),__('created successfully'));
    }

    public function update($id,UpdateRequest $updateRequest)
    {
        $data = ApplyAssessmentWorkExperienceScore::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(ApplyAssessmentWorkExperienceScore::columns(), collect($updateRequest->validated()), collect([$updateRequest])));
        $data->refresh();
        return success_true(new ApplyAssessmentWorkExperienceScoreResource($data),__('update successfully'));
    }

    public function destroy($id,Request $request)
    {
        ApplyAssessmentWorkExperienceScore::query()->where(['id'=>$id])->first()->delete();
        return success_true('',__("Deleted successfully"));
    }

}
