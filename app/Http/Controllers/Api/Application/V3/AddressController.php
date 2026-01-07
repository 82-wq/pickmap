<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Address\UpdateRequest;
use App\Http\Requests\Api\Application\V3\Address\StoreRequest;
use App\Http\Resources\Application\V3\AddressCollection;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Address;


class AddressController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('ApiLocalization');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/address",
     *     security={ {"sanctum": {} }},
     *     summary="دریافت لیست آدرس ها کاربر",
     *     tags={"address","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="آیدی خود کاربر یا یکی از اعضای خانوادش",
     *       example=546,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get address list"
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @param Request $request
     *
     * @return AddressCollection
     */
    public function index(Request $request)
    {
        $user_id = $request->user_id ?: auth()->id();

        // CHECK 'user_id' EXISTS ON CURRENT USER RELATIONS (PARENT,PARTNER,CHILDREN)
       Auth::user()->getUserOrUserFamilyByRequest($user_id);

        $address = Address::query()
                    ->where('user_id',$user_id )
                    ->with(['country','state','city'])
                    ->orderBy('id','DESC')->get();

        return (new AddressCollection($address))->LangInfo($request->lang);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/address",
     *     security={ {"sanctum": {} }},
     *     summary="ذخیره آدرس کاربر بر اساس user_id",
     *     tags={"address","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="آیدی خود کاربر یا یکی از اعضای خانوادش",
     *       example=546,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="country_id",
     *       description="آیدی کشوز",
     *       example=103,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="state_id",
     *       description="",
     *       example=3945,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="city_id",
     *       description="آیدی شهر",
     *       example=135129,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="from_date",
     *       description="تاریخ شروع",
     *       example="2021-06-12",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="to_date",
     *       description="تاریخ پایان",
     *       example="2022-06-15",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="address",
     *       example=546,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="zip_code",
     *       example=4567467689,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Address is Stored",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     )
     * )
     *
     * @param StoreRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRequest $request)
    {
        $user_id = $request->user_id ?: auth()->id();

        // CHECK 'user_id' EXISTS ON CURRENT USER RELATIONS (PARENT,PARTNER,CHILDREN)
       Auth::user()->getUserOrUserFamilyByRequest($user_id);

        Address::query()->create($request->merge(['user_id'=>$user_id])->except(['lang']));
        return success_true(NULL, __("address added successfully"));
    }

    /**
     * @OA\Get(
     *     path="/api/v3/address/{address_id}",
     *     security={ {"sanctum": {} }},
     *     summary="get to show single address",
     *     tags={"address","all"},
     *     @OA\Parameter(
     *       name="address_id",
     *       description="address id",
     *       example=455,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get show address",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @param int $id
     *
     * @return void
     */
    public function show($id)
    {
        $address = Address::query()->findOrFail($id);
        Auth::user()->getUserOrUserFamilyByRequest($address->user_id);
        return  new AddressCollection([$address]);
    }

    /**
     * @OA\Patch(
     *     path="/api/v3/address/{address_id}",
     *     security={ {"sanctum": {} }},
     *     summary="update address by address_id",
     *     tags={"address","all"},
     *     @OA\Parameter(
     *       name="address_id",
     *       description="address id",
     *       example=455,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="country_id",
     *       description="آیدی کشوز",
     *       example=103,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="state_id",
     *       description="",
     *       example=3945,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="city_id",
     *       description="آیدی شهر",
     *       example=135129,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="from_date",
     *       description="تاریخ شروع",
     *       example="2021-06-12",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="to_date",
     *       description="تاریخ پایان",
     *       example="2022-06-15",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="address",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="zip_code",
     *       example=4567467689,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Address is Stored",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     )
     * )
     *
     * @param UpdateRequest $request
     * @param int           $id
     *
     * @return Response
     */
    public function update(UpdateRequest $request, $id)
    {

        $userRelationIds =  Auth::user()->getUserRelatedUserIds();
        $address = Address::query()->whereIn('user_id',$userRelationIds)->where('id',$id)->first();


//        return ['req'=>$request->all(),'add'=>$address];
        if($address->status != 'accepted'){
//            $address->update($request->except(['lang']));
//            $address->refresh();
//            $address = Address::query()->where(['id'=>$address->id])->first();
            $address->update(MagicQuery(Address::columns(), collect($request->validated()), collect($address)));
            $address->refresh();
            return success_true($address, __("address update successfully"));
        }else{
            return success_true($address, __("address can`t update"));
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy($id)
    {
        //
    }
}
