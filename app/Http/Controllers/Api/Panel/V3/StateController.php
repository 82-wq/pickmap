<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\StateSummeryResource;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;


class StateController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $states = State::Filter($request)
            ->select(['name','id','country_id'])
            ->orderBy('name','ASC')
            ->get();

        if($request->has('is_select') && $request->get('is_select') == 1)
            return $this->generateSelectOptions($states);

        return success_true(StateSummeryResource::collection($states));
    }

     public function show($id,Request $request)
    {
        $state = State::query()->where(['id'=>$id])->select(['name','id','country_id'])->firstOrFail();
        return success_true(new StateSummeryResource($state));
    }


    private function generateSelectOptions($states){
        $arr = [];
        foreach ($states as $state){
            array_push($arr,['value'=>$state->id, 'label'=>$state->name]);
        }
        return success_true($arr);
    }
}
