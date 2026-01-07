<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\CitizenshipConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\CitizenshipOrPr\IndexRequest;
use App\Http\Requests\Api\Application\V3\CitizenshipOrPr\ShowRequest;
use App\Http\Requests\Api\Application\V3\CitizenshipOrPr\StoreRequest;
use App\Http\Requests\Api\Application\V3\CitizenshipOrPr\UpdateRequest;
use App\Http\Resources\Application\V3\CitizenshipOrPrResource;
use App\Models\CitizenshipOrPr;
use App\Models\User;

class CitizenshipOrPrController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/citizenship",
     *     security={ {"sanctum": {} }}, 
     *     summary="لیست سابقه شهروندی کاربر یا اعضای خانواده کاربر",
     *     tags={"citizenship","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id or currnet user relations",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="type",
     *       in="query",
     *       @OA\Schema(type="string",enum={"citizenship","pr"})
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="list citizenship",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */   
    public function index(IndexRequest $request)
    {
        $this->checkAccess($request);

        $citizenshipOrPr  = User::find($request->user_id)->citizenship();
        if ($request->type)
            $citizenshipOrPr->where('type',$request->type);

        $citizenshipOrPr = $citizenshipOrPr->get();
        return CitizenshipOrPrResource::collection($citizenshipOrPr);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/citizenship",
     *     security={ {"sanctum": {} }}, 
     *     summary="store citizenship",
     *     tags={"citizenship","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="country_id",
     *       example=51,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string"),
     *      ),     
     *     @OA\Parameter(
     *       name="type",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"citizenship","pr"},default="citizenship"),
     *      ),  
     *   @OA\Parameter(
     *       name="start_date",
     *       example="2012-06-12",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="date" )
     *       ),
     *   @OA\Parameter(
     *       name="end_date",
     *       example="2012-06-19",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="date" )
     *       ),
     *     @OA\Response(
     *         response=200,
     *         description="store citizenship successfully",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */    
    public function store(StoreRequest $request)
    {
        $this->checkAccess($request);

        $inputs = $this->getInputs($request);
        $citizenship = User::find($inputs['user_id'])->citizenship()->create($inputs);

        return ($citizenship instanceof CitizenshipOrPr)
            ? success_true(null,__('created successfully'))
            : success_false(__('Information could not be saved'));
    }


    /**
     * @OA\Patch(
     *     path="/api/v3/citizenship/{citizenship_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="update citizenship",
     *     tags={"citizenship","all"},
     *     @OA\Parameter(
     *       name="citizenship_id",
     *       description="valid citizenship_id",
     *       example=4,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="country_id",
     *       example=29,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string"),
     *      ),     
     *     @OA\Parameter(
     *       name="type",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"citizenship","pr"},default="citizenship"),
     *      ),  
     *   @OA\Parameter(
     *       name="start_date",
     *       example="2014-06-12",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="date" )
     *       ),
     *   @OA\Parameter(
     *       name="end_date",
     *       example="2017-07-19",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="date" )
     *       ),
     *     @OA\Response(
     *         response=200,
     *         description="update citizenship successfully",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */    
    public function update(UpdateRequest $request,$id)
    {
        $this->checkAccess($request);
        
        $citizenship = CitizenshipOrPr::query()->findOrFail($id);
        $inputs = $this->getInputs($request,$citizenship->type);

        unset($inputs['type']);
        $citizenship->update($inputs);

        return ($citizenship instanceof CitizenshipOrPr)
            ? success_true(null,__('updated successfully'))
            : success_false(__('Information could not be saved'));
    }

    /**
     * @OA\Delete(
     *     path="/api/v3/citizenship/{citizenship_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="Delete single citizenship by id",
     *     tags={"citizenship","all"},
     *     @OA\Parameter(
     *       name="citizenship_id",
     *       description="valid citizenship_id",
     *       example=2,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="delete citizenship",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */   
    public function destroy($id)
    {
        $delete = CitizenshipOrPr::query()->findOrFail($id);

        $this->checkAccess($delete->user_id);

        return ($delete->delete())
            ? success_true(__('deleted successfully'))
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
        $inputs = $request->only(['type', 'country_id','user_id']);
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

    /**
     * @OA\Get(
     *     path="/api/v3/citizenship/{citizenship_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="show single citizenship by id",
     *     tags={"citizenship","all"},
     *     @OA\Parameter(
     *       name="citizenship_id",
     *       description="valid citizenship_id",
     *       example=2,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="show citizenship",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */   
    public function show(ShowRequest $request)
    {
        $citizenship = CitizenshipOrPr::query()->findOrFail($request->id);
        $this->checkAccess($citizenship->user_id);
        return new CitizenshipOrPrResource($citizenship);
    }


    // check user_id has any relation with current logged in user
    private function checkAccess($request):void
    {
        auth()->user()->getUserOrUserFamilyByRequest($request);
    }
}
