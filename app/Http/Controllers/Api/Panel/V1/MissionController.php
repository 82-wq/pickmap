<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V1\MissionCollection;
use App\Http\Resources\Panel\V1\MissionResource;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class MissionController extends Controller
{

    protected $feature = 'missions';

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
    public function index(Request $request)
    {
        $q = Mission::query();
        if (!empty($request->is_head)){
            $q->where('is_head',$request->is_head);
        }
        if (!empty($request->keyword)){
            $q = Mission::WhereLike($request->keyword);
        }
        $missions = $q->get();
        return (new MissionCollection($missions))->LangInfo($request->lang);
    }



    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id,Request $request)
    {
        $mission = Mission::where(['id'=>$id])->first();
        return (new MissionResource($mission))->LangInfo($request->lang);
    }


}
