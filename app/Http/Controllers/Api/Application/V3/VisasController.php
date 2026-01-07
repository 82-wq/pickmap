<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\VisaConstant;
use App\Http\Requests\Api\Application\V3\Dashboard\IndexRequest;
use App\Http\Resources\Application\V3\Address\AddressResource;
use App\Http\Resources\Application\V3\Event\EventResource;
use App\Http\Resources\Application\V3\UserCurrentLocation\UserCurrentLocationResource;
use App\Http\Resources\Application\V3\Visa\VisaSummeryResource;
use App\Models\Apply;
use App\Models\Event;
use App\Models\EventRegister;
use App\Models\Motivational;
use App\Models\UserCurrentLocation;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Address;


class VisasController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('ApiLocalization');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/visas",
     *     security={ {"sanctum": {} }},
     *     tags={"visa","list"},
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
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(IndexRequest $request)
    {
        $list = Visa::where(['status' => 'active'])->orderBy('name','ASC')->get();
        if ($list) return VisaSummeryResource::collection($list);
        return null;
    }


}
