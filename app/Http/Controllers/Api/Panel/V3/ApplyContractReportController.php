<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplyContractReportResource;
use App\Http\Resources\Panel\V3\ApplySurveyReportResource;
use App\Models\Apply;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ApplyContractReportController extends Controller
{
    protected $feature = 'applies';
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $list = Apply::Filter($request);
        if(!checkAccessAllApply()){
            $list->whereIn('id',findOperatorApplyIDs());
        }
        if ($request->date_type && $request->from_date)
            $list = $list->where($request->date_type,'>=',new Carbon($request->from_date));
        if ($request->date_type && $request->to_date)
            $list = $list->where($request->date_type,'<=',new Carbon($request->to_date));

        $list = $list->with(['user']);


        $list = $list->orderBy($request->get('order_by_key',($request->get('date_type','id'))),$request->get('order_by_value','ASC'));

        if($request->has('pagination')){
            $list = $list->paginate($request->get('limit',10));
        }else{
            $list = $list->get();
        }
        return ApplyContractReportResource::collection($list);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->get('survey_is_active')){
            $survey = Survey::query()->whereNull('deleted_at')->where(['is_active'=>$request->get('survey_is_active')])->get();
        }else{
            $survey = Survey::query()->orderBy('is_active','DESC')->whereNull('deleted_at')->get();
        }

        return success_true($survey);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

}
