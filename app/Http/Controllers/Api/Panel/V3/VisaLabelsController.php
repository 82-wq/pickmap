<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\UserApplyResource;
use App\Http\Resources\Panel\V3\VisaLabelsResource;
use App\Models\Apply;
use App\Models\Label;
use Illuminate\Http\Request;


class VisaLabelsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $applies = Label::query()->where(['visa_id'=>$request->get('visa_id')])->orderBy('position','ASC')->get();
        return success_true(VisaLabelsResource::collection($applies));
    }

}
