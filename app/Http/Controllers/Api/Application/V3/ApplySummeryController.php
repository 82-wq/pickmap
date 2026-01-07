<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Apply\ShowRequest;
use App\Http\Resources\Application\V3\ApplyCollection;
use App\Http\Resources\Application\V3\ApplyResource;
use App\Http\Resources\Application\V3\ApplySummeryCollection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Models\Apply;
use Illuminate\Http\Request;
use function Clue\StreamFilter\fun;
use OpenApi\Annotations as OA;


class ApplySummeryController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');

    }

    /**
     * @OA\Get(
     *     path="/api/v3/apply-summery",
     *     security={ {"sanctum": {} }},
     *     summary="get apply summery list",
     *     tags={"apply-summery","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="User id",
     *       example=2,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get apply list"
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     *
     * @return ApplySummeryCollection
     */
    public function index(Request $request)
    {

        $apply = Apply::where(['user_id' => Auth::id()])
            ->select(['id','is_active','operator_id','visa_id','case_number','label_id'])
            ->with([
                       "lastLabelDuration" => function ($q) use ($request) {
                           return $q->select(['id','label_id','apply_id'])->with([
                                                                                     'label:id,en_name,name,bg_color,text_color'
                                                                                 ]);
                       },
                       "visa:id,name,en_name,image",
                       'package:id,en_name',
                       'operator:id,first_name,last_name',
                   ])->orderBy('status',$request->get('order_by','DESC'))->get();

//        return $apply;
        return (new ApplySummeryCollection($apply))->LangInfo($request->lang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return void
     */
    public function store(Request $request)
    {
    }

    public function show(ShowRequest $request)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return void
     */
    public function update(Request $request, $id)
    {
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
