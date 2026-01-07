<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\AustralianFamily\IndexRequest;
use App\Http\Requests\Api\Application\V3\AustralianFamily\ShowRequest;
use App\Http\Requests\Api\Application\V3\AustralianFamily\StoreRequest;
use App\Http\Requests\Api\Application\V3\AustralianFamily\UpdateRequest;
use App\Http\Resources\Application\V3\AustralianFamilyResource;
use App\Models\AustralianFamily;
use App\Models\User;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class AustralianFamilyController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/australian-families",
     *     security={ {"sanctum": {} }}, 
     *     summary="لیست اقوام کاربر در استرالیا",
     *     tags={"user australian families","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="list australian families",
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
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);
        return AustralianFamilyResource::collection($user->australianFamilies);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/australian-families",
     *     security={ {"sanctum": {} }}, 
     *     summary="store australian families",
     *     tags={"user australian families","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="relation",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"father","mother","brother","sister","grand_father","grand_mother","fathers_brother","mothers_brother","fathers_sister","mothers_sister"},default="mother"),
     *      ),     
     *   @OA\Parameter(
     *      name="first_name",
     *      description="max 191",
     *       example="مادر",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="last_name",
     *      description="max 191",
     *       example="زرآبادی",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *       name="birth_date",
     *       example="2008-10-20",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="date" )
     *       ),
     *   @OA\Parameter(
     *      name="birth_country_id",
     *       example="103",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="birth_state_id",
     *       example="3941",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="birth_city_id",
     *       example="134740",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="state_id",
     *       example="3909",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="city_id",
     *       example="3961",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="address",
     *       example="آدرس در استرالیا",
     *       description="max 500",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="phone",
     *       example="34567307423",
     *       description="max 20",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="email",
     *      description="max 191",
     *       example="sample@gmail.com",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="email")
     *       ),
     *     @OA\Response(
     *         response=200,
     *         description="store australian families is successfully",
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
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // store by $request->validated()
        $australian_family = AustralianFamily::create(MagicQuery(AustralianFamily::columns(), collect($request->validated()), collect([])));
        $australian_family->refresh();
        return success_true(new AustralianFamilyResource($australian_family),__('created successfully'));
    }

    /**
     * @OA\Patch(
     *     path="/api/v3/australian-families/{australian_families_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="update australian families",
     *     tags={"user australian families","all"},
     *     @OA\Parameter(
     *       name="australian_families_id",
     *       description="valid australian_families_id",
     *       example=20,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="relation",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"father","mother","brother","sister","grand_father","grand_mother","fathers_brother","mothers_brother","fathers_sister","mothers_sister"},default="mother"),
     *      ),     
     *   @OA\Parameter(
     *      name="first_name",
     *      description="max 191",
     *       example="مادر",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="last_name",
     *      description="max 191",
     *       example="زرآبادی",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *       name="birth_date",
     *       example="2008-10-20",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="date" )
     *       ),
     *   @OA\Parameter(
     *      name="birth_country_id",
     *       example="103",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="birth_state_id",
     *       example="3941",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="birth_city_id",
     *       example="134740",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="state_id",
     *       example="3909",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="city_id",
     *       example="3961",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="address",
     *       example="آدرس در استرالیا",
     *       description="max 500",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="phone",
     *       example="34567307423",
     *       description="max 20",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *       ),
     *   @OA\Parameter(
     *      name="email",
     *      description="max 191",
     *       example="sample@gmail.com",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",format="email")
     *       ),
     *     @OA\Response(
     *         response=200,
     *         description="update australian families is successfully",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */
    public function update(UpdateRequest $request)
    {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        // update by $request->validated()
        $australian_family = AustralianFamily::query()->findOrFail($request->id);
        $australian_family->update(MagicQuery(AustralianFamily::columns(), collect($request->validated()), collect($request)));
        $australian_family->refresh();
        return success_true(new AustralianFamilyResource($australian_family),__('updated successfully'));
    }

    /**
     * @OA\Get(
     *     path="/api/v3/australian-families/{australianـfamilies_id}", 
     *     security={ {"sanctum": {} }}, 
     *     summary="مشاهده جزییات اقوام کاربر",
     *     tags={"user australian families","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="australianـfamilies_id",
     *       description="valid australianـfamilies_id",
     *       example=21,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="show australian families",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */        
    public function show (ShowRequest $request) {
        // check family
        $user = User::where('id', Auth::Id())->first();
        $user->getUserOrUserFamilyByRequest($request);

        $australian_family = AustralianFamily::findOrFail($request->id);
        return success_true(new AustralianFamilyResource($australian_family));
    }

}
