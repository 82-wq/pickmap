<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\ApplyAssessment\UpdateRequest;
use App\Http\Requests\Api\Panel\V3\ApplyAssessment\StoreRequest;
use App\Http\Resources\Panel\V3\ApplyAssessmentResource;
use App\Http\Resources\Panel\V3\InvitationResource;
use App\Models\ApplyAssessment;
use App\Models\Invitation;
use Illuminate\Http\Request;
use mysql_xdevapi\Exception;


class ApplyAssessmentController extends Controller
{

    protected $feature = 'apply-assessment';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $applyAssessment = ApplyAssessment::Filter($request);
        if (!empty($request->get('search'))) {
            $applyAssessment = ApplyAssessment::WhereLike($request->get('search'));
        }
        $applyAssessment = $applyAssessment->orderBy('created_at',$request->get('order_by','DESC'));
        if($request->get('list')){
            $applyAssessment = $applyAssessment->get();
        }else{
            $applyAssessment = $applyAssessment->paginate($request->get('limit',10));
        }
        return ApplyAssessmentResource::collection($applyAssessment);
    }

    public function show($id,Request $request)
    {
        $data = ApplyAssessment::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new ApplyAssessmentResource($data));
    }

    public function store(StoreRequest $storeRequest)
    {
        $data = ApplyAssessment::create(MagicQuery(ApplyAssessment::columns(), collect($storeRequest->validated()), collect([])));
        $data->refresh();
        return success_true(new ApplyAssessmentResource($data),__('created successfully'));
    }

    public function update($id,UpdateRequest $updateRequest)
    {
        $data = ApplyAssessment::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(ApplyAssessment::columns(), collect($updateRequest->validated()), collect([$updateRequest])));
        $data->refresh();
        return success_true(new ApplyAssessmentResource($data),__('update successfully'));
    }

    public function destroy($id,Request $request)
    {
        ApplyAssessment::query()->where(['id'=>$id])->first()->delete();
        return success_true('',__("Deleted successfully"));
    }

}
