<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\ApplyAssessmentConstant;
use App\Constants\EOIConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\EOI\StoreRequest;
use App\Http\Requests\Api\Panel\V3\EOI\UpdateRequest;
use App\Http\Resources\Panel\V3\EOIResource;
use App\Http\Resources\Panel\V3\InvitationResource;
use App\Http\Resources\Panel\V3\JobCodeResource;
use App\Models\ApplyAssessment;
use App\Models\EOI;
use App\Models\EOILog;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvitationReportController extends Controller
{

    protected $feature = 'invitations-report';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $data = Invitation::Filter($request);
        if(!checkAccessAllApply()){
            $data->whereHas('apply', function ($query) {
                return $query->whereIn('id',findOperatorApplyIDs());
            });
        }
        if ($request->date_type && $request->from_date)
            $data = $data->where($request->date_type,'>=',Carbon::parse($request->from_date));
        if ($request->date_type && $request->to_date)
            $data = $data->where($request->date_type,'<=',Carbon::parse($request->to_date));

        $data = $data->orderBy($request->get('order_by', 'id'), $request->get('order_by_value', 'DESC'));
       // $data = $data->with(['eoiLastLog']);
        if ($request->get('pagination')) {
            $data = $data->paginate($request->get('limit', 10));
        } else {
            $data = $data->get();
        }
        return InvitationResource::collection($data);
    }
    public function show($id)
    {
        $data = Invitation::where(['id'=>$id])->firstOrFail();
        return success_true(new InvitationResource($data));
    }



}
