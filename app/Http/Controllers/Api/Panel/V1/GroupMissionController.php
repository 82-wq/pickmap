<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\GroupMission\UpdateRequest;
use App\Http\Resources\Panel\V1\GroupMissionCollection;
use App\Http\Resources\Panel\V1\GroupMissionResource;
use App\Models\Structure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class GroupMissionController extends Controller
{

    protected $feature = 'groups';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return void
     */
    public function index($group_id,Request $request)
    {
        $missions = Structure::where(['group_id'=>$group_id,'parent_id'=>0])->whereNull('form_id')->with('mission')->orderBy('position','ASC')->get();
        return (new GroupMissionCollection($missions))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store($group_id,Request $request)
    {
        $missions = Structure::where(['group_id'=>$group_id,'parent_id'=>0,'mission_id'=>$request->mission_id,'for'=>'client','form_id'=>NULL])->first();
        if (empty($missions)){
            Structure::create(['group_id'=>$group_id,'parent_id'=>0,'mission_id'=>$request->mission_id,'for'=>'client','position'=>0,'form_id'=>NULL]);
            return success_true(NULL,__("created successfully"));
        }
        else{
            return success_false(['mission_id'=>[__("This mission has already been registered")]]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($group_id,$mission_id,Request $request)
    {
        $mission = Structure::where(['group_id'=>$group_id,'mission_id'=>$mission_id])->with('mission')->withCount('children')->first();
        return (new GroupMissionResource($mission))->LangInfo($request->lang);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return void
     */
    public function update(UpdateRequest $request, $id)
    {
        foreach ($request->rows as $row){
            $structure = Structure::where('id',$row["structure_id"])->first();
            if (!empty($structure)){
                $structure->update(['position'=>$row["position"]]);
            }
        }
        return success_true(Null,[__("updated successfully")]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($group_id,$mission_id,Request $request)
    {
        $Structure = Structure::where(['id'=>$request->structure_id,'group_id'=>$group_id,'parent_id'=>0,'mission_id'=>$mission_id])->withCount('children')->first();
        if (!empty($Structure) && $Structure->children_count == 0){
            $Structure->delete();
            return success_true(Null,[__("deleted successfully")]);
        }
        elseif (!empty($Structure) && $Structure->children_count > 0){
            return success_false(['mission_id'=>[__("This mission has a subset that can not be deleted")]]);
        }
        else{
            return success_false(['mission_id'=>[__("The information sent is incorrect The mission was not found")]]);
        }
    }

}
