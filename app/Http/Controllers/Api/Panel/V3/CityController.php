<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\CitySummeryResource;
use App\Models\City;
use Illuminate\Http\Request;


class CityController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $city = City::Filter($request)
            ->select(['name','id','state_id','country_id'])
            ->orderBy('name','ASC')
            ->get();
        $arr = [];
        foreach ($city as $ci){
            array_push($arr,['value'=>$ci->id,'label'=>$ci->name]);
        }
        return success_true($arr);
    }

     public function show($id,Request $request)
    {
        $city = City::query()->where(['id'=>$id])->select(['name','id','state_id','country_id'])->firstOrFail();
        return success_true(new CitySummeryResource($city));
    }

}
