<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Application\V3\ApplyAssessmentResource;
use App\Http\Resources\Application\V3\InvitationResource;
use App\Models\ApplyAssessment;
use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *  path="/api/v3/apply-assessments",
     *  security={ {"sanctum": {} }},
     *  summary="apply assessments list",
     *  tags={"admission","all"},
     *  @OA\Parameter(
     *      name="apply_id",
     *      description="Filter list by apply_id",
     *      example=1266,
     *      in="query",
     *      required=false,
     *      @OA\Schema(type="string")
     *  ),
     *   @OA\Response(
     *      response=200,
     *      description="get Successfully",
     *   ),
     *   @OA\Response(
     *      response=422,
     *      description="Access denied",
     *   ),
     * )
     * @param Request $request
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $apply_id = $request->get('apply_id');
        $userID = auth()->id();
        if(empty($apply_id)) {
            return success_false(['error' => ['apply_id is required']]);
        }

        $list = Invitation::query();
        $list = $list->where(['user_id'=>$userID,'apply_id'=>$apply_id]);
        $list = $list->orderBy('updated_at', $request->get('order_by', 'DESC'));
        $list = $list->with(
            [
                'state',
                'job_code',
            ]);

        if($request->has('pagination') && $request->get('pagination') == 1){
            $list = $list->paginate($request->get('limit',10));
        }else{
            $list = $list->get();
        }
        return InvitationResource::collection($list);
    }


}
