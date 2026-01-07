<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\UserChange\IndexRequest;
use App\Http\Requests\Api\Application\V3\UserChange\ShowRequest;
use App\Http\Requests\Api\Application\V3\UserChange\StoreRequest;
use App\Http\Requests\Api\Application\V3\UserChange\UpdateRequest;
use App\Http\Resources\Application\V3\UserChangeResource;
use App\Models\User;
use App\Models\UserChange;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class UserChangeController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/user-changes",
     *     security={ {"sanctum": {} }}, 
     *     summary="لیست تغییرات کاربر ماننده تغییرات شناسنامه ای",
     *     tags={"user changes","all"},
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
     *         description="get user change list",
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
        return UserChangeResource::collection($user->userChanges);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/user-changes",
     *     security={ {"sanctum": {} }}, 
     *     summary="store user changes",
     *     tags={"user changes","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="valid user_id",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     
     *     @OA\Parameter(
     *       name="type",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"first_name","last_name","birth_date"},default="first_name")
     *     ),
     *     @OA\Parameter(
     *       name="old",
     *       example="عباس",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="new",
     *       example="جعفر",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="change_at",
     *       example="2022-01-05",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="description",
     *       example="توضیح کوتاه",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="updated_at",
     *       example="2020-02-02",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="store user chnages is successfully",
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
        $user_change = UserChange::create(MagicQuery(UserChange::columns(), collect($request->validated()), collect([])));
        $user_change->refresh();
        return success_true(new UserChangeResource($user_change), __('created successfully'));
    }

    /**
     * @OA\Patch(
     *     path="/api/v3/user-changes/{user_change_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="update user changes",
     *     tags={"user changes","all"},
     *     @OA\Parameter(
     *       name="user_change_id",
     *       description="valid user_changes id",
     *       example=31,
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
     *       name="type",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"first_name","last_name","birth_date"},default="first_name")
     *     ),
     *     @OA\Parameter(
     *       name="old",
     *       example="2عباس",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="new",
     *       example="2جعفر",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="change_at",
     *       example="2022-01-05",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="description",
     *       example="توضیح کوتاه",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="updated_at",
     *       example="2020-02-02",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="update user chnages is successfully",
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
        $user_change = UserChange::query()->findOrFail($request->id);
        $user_change->update(MagicQuery(UserChange::columns(), collect($request->validated()), collect($request)));
        $user_change->refresh();
        return success_true(new UserChangeResource($user_change), __('updated successfully'));
    }

    /**
     * @OA\Get(
     *     path="/api/v3/user-changes/{user_change_id}",
     *     security={ {"sanctum": {} }}, 
     *     summary="مشاهده تغییر براساس آیدی جدول",
     *     tags={"user changes","all"},
     *     @OA\Parameter(
     *       name="user_change_id",
     *       description="valid user_changes id",
     *       example=31,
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
     *     @OA\Response(
     *         response=200,
     *         description="show user change item",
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

        $languageCertificate = UserChange::findOrFail($request->id);
        return success_true(new UserChangeResource($languageCertificate),__('updated successfully'));
    }

}
