<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\CountrySummeryResource;
use App\Models\Country;
use Illuminate\Http\Request;


class CountryController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $countries = Country::query()
            ->select(['name','id'])
            ->orderBy('id','ASC')->get();
        $arr = [];
        foreach ($countries as $country){
            array_push($arr,['value'=>$country->id,'label'=>$country->name]);
        }
        return success_true($arr);
    }

    public function show(Request $request,$id)
    {
        $country = Country::query()->where(['id'=>$id])->select(['name','id'])->firstOrFail();
        return success_true(new CountrySummeryResource($country));
    }

}
