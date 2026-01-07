<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\ApplySurveyReportResource;
use App\Models\ApplySurvey;
use App\Models\Survey;
use Illuminate\Http\Request;

class ApplySurveyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $list = ApplySurvey::Filter($request);
        $list = $list->with(['user','operator','apply','visa','survey','label']);
        $list = $list->orderBy($request->get('order_by_key','id'),$request->get('order_by_value','DESC'));
        $list = $list->paginate($request->get('limit',10));
        return ApplySurveyReportResource::collection($list);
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
