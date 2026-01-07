<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\CitizenshipConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\CitizenshipOrPr\IndexRequest;
use App\Http\Requests\Api\Panel\V1\CitizenshipOrPr\StoreRequest;
use App\Http\Resources\Application\V3\CitizenshipOrPrResource;
use App\Models\CitizenshipOrPr;
use App\Models\Role;
use App\Models\User;
use function auth;
use function success_false;
use function success_true;

class CitizenshipOrPrController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(IndexRequest $request,$user_id)
    {
        $citizenshipOrPr  = User::findOrFail($user_id)->citizenship();

        if ($request->type)
            $citizenshipOrPr->where('type',$request->type);

        $citizenshipOrPr = $citizenshipOrPr->get();
        return CitizenshipOrPrResource::collection($citizenshipOrPr);
    }

    public function show($user_id,$citizenship_id)
    {
        $citizenshipOrPr  = User::findOrFail($user_id)->citizenship()->where('id',$citizenship_id)->get();

        return CitizenshipOrPrResource::collection($citizenshipOrPr);
    }

    public function store(StoreRequest $request)
    {
        $inputs = $this->getInputs($request);

        $citizenship = User::findOrFail($request->user_id)->citizenship()->create($inputs);

        return ($citizenship instanceof CitizenshipOrPr)
            ? success_true(__('created successfully'))
            : success_false(__('Information could not be saved'));
    }


    public function update(StoreRequest $request,$user_id,$citizenship_id)
    {
        $citizenship = User::findOrFail($user_id)->citizenship()->findOrFail($citizenship_id);

        $inputs = $this->getInputs($request,$citizenship->type);

        unset($inputs['type']);
        $citizenship->update($inputs);

        return ($citizenship instanceof CitizenshipOrPr)
            ? success_true(__('created successfully'))
            : success_false(__('Information could not be saved'));
    }

    public function destroy($user_id,$citizenship_id)
    {
        $delete = User::findOrFail($user_id)->citizenship()
                    ->findOrFail($citizenship_id)->delete();

        return ($delete) ? success_true(__('deleted successfully'))
            : success_false(__('deleted failed'));
    }

    /**
     * BELOW METHOD MANAGE REQUEST DATA BY CHECK HTTP METHOD AND USE CASE
     * (IF $alreadyExistsType BE FILL IT'S MEAN USED FOR UPDATE)
     * $alreadyExistsType JUST USED FOR UPDATE METHOD
     * @param StoreRequest $request
     * @param String $alreadyExistsType
     * @return array
     */
    public function getInputs(StoreRequest $request,String $alreadyExistsType = ''): array
    {
        $inputs = $request->only(['type', 'country_id','status']);
        $method = $request->method();

        if ($method == 'POST' && $request->type == CitizenshipConstant::TYPE_CITIZENSHIP)
        {
             $inputs = array_merge($inputs, $request->only(['start_date', 'end_date']));
        }
        elseif ($method == 'PUT' && $alreadyExistsType == CitizenshipConstant::TYPE_CITIZENSHIP)
        {
                $inputs = array_merge($inputs, $request->only(['start_date', 'end_date']));
        }


        return $inputs;
    }
}
