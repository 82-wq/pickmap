<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\ApplyAssessmentConstant;
use App\Constants\EOIConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\EOI\StoreRequest;
use App\Http\Requests\Api\Panel\V3\EOI\UpdateRequest;
use App\Http\Resources\Panel\V3\EOIResource;
use App\Http\Resources\Panel\V3\JobCodeResource;
use App\Models\ApplyAssessment;
use App\Models\EOI;
use App\Models\EOILog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EOIController extends Controller
{

    protected $feature = 'eoi';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $data = EOI::query();

        if($request->has('apply_id') && !empty($request->get('apply_id')))
        {
            $data = $data->where('apply_id',$request->get('apply_id'));
        }

        if($request->has('operator_id') && !empty($request->get('operator_id')))
        {
            $data = $data->where('operator_id',$request->get('operator_id'));
        }

        if($request->has('state_id') && !empty($request->get('operator_id')))
        {
            $data = $data->where('state_id',$request->get('state_id'));
        }

        if($request->has('subclass') && !empty($request->get('operator_id')))
        {
            $data = $data->where('subclass',$request->get('subclass'));
        }


        $data = $data->orderBy($request->get('order_by', 'id'), $request->get('order_by_value', 'DESC'));
        $data = $data->with(['eoiLastLog']);
        if ($request->get('list')) {
            $data = $data->get();
        } else {
            $data = $data->paginate($request->get('limit', 10));
        }

//        $applyAssessmentPositive = ApplyAssessment::query()->where(
//            [
//                'apply_id' => $request->get('apply_id'),
//                'assessment_result' => ApplyAssessmentConstant::AssessmentResult_positive
//            ])->pluck('job_code_id')->toArray();

        return EOIResource::collection($data);
//        return success_true(['data'=>EOIResource::collection($data),'apply_assessment'=>$applyAssessmentPositive]);
    }

    public function filterJobCodeByUserInEOI(Request $request){
        $applyID = $request->get('apply_id');
        $relation = $request->get('relation');
        if($relation == 'partner'){
            return success_true(JobCodeResource::collection(\App\Models\JobCode::get()));
        }
        if($relation == 'main_applicant'){
            $listJobCodePositive = \App\Models\ApplyAssessment::where(['apply_id' => $applyID,'assessment_result'=>'positive'])->pluck('job_code_id')->toArray();
            $jobList = \App\Models\JobCode::whereIn('id',$listJobCodePositive)->get();
            return success_true(JobCodeResource::collection($jobList));
        }
    }

    public function store(StoreRequest $request)
    {

        $list_subclass = json_decode($request->get('list_subclass'));
        if (!empty($list_subclass)) {
            foreach ($list_subclass as $subclass) {
                $type = ['EOI'];
                if($subclass->state_id == 3903 || $subclass->state_id == 3905){
                    //VIC || QLD
                    $type = ['EOI','ROI'];
                }elseif ($subclass->state_id == 3907){
                    //ACT
                    $type = ['EOI','Matrix'];
                }

                foreach ($type as $tt){
                    EOI::query()->create(
                        [
                            'user_id' => $request->get('user_id'),
                            'visa_id' => $request->get('visa_id'),
                            'apply_id' => $request->get('apply_id'),
                            'job_code_id' => $request->get('job_code_id'),
                            'operator_id' => $request->get('operator_id'),
                            'subclass' => $subclass->subclass,
                            'state_id' => $subclass->state_id,
                            'type' => $tt,
                            'status' => EOIConstant::EOI_STATUS_IN_PROGRESS,
                            //'created_at' => Carbon::parse($request->get('created_at')),
                        ]
                    );
                }
            }
        }

        return success_true(true, __('created successfully'));
    }


    public function show($id)
    {
        $data = EOI::where(['id'=>$id])->with(['eoiLog'])->firstOrFail();
        return success_true(new EOIResource($data));
    }


    public function update($id, UpdateRequest $request)
    {

        $data = EOI::where(['id'=>$id])->with(['eoiLog'])->firstOrFail();
        $data->status = $request->get('status');
        $data->invitation_status = $request->get('invitation_status');
        $data->created_at = Carbon::parse($request->get('created_at'));
        $data->save();
        $data->refresh();
        return success_true(new EOIResource($data),__("Update successfully"));
    }

    public function destroy($id)
    {
        EOI::query()->where(['id' => $id])->firstOrFail()->delete();
        EOILog::query()->where(['eoi_id'=>$id])->delete();
        return success_true(true, __("Delete Successfully"));
    }

}
