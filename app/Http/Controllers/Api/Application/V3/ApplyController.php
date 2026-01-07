<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Apply\ShowRequest;
use App\Http\Resources\Application\V3\ApplyCollection;
use App\Http\Resources\Application\V3\ApplyResource;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Models\Apply;
use Illuminate\Http\Request;


class ApplyController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');

    }

    /**
     * @OA\Get(
     *     path="/api/v3/apply",
     *     security={ {"sanctum": {} }},
     *     summary="get apply list",
     *     tags={"apply","all"},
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
     * @return ApplyCollection
     */
    public function index(Request $request)
    {
        $apply = Apply::where(['user_id' => Auth::id()])->with([
            'groups',
            'installments',
            'medias',
            'introductions',
            "label",
            "labelDurations",
            "lastLabelDuration",
            "visa" => function($q){
                $q->with([
                    'labels' => function ($qq){
                        $qq->where(['show_for_client'=>1]);
                    }
                ]);
            },
        ])->orderBy('status','DESC')->get();

//        return $apply;
        return (new ApplyCollection($apply))->LangInfo($request->lang);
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


    /**
     * @OA\Get(
     *     path="/api/v3/apply/{apply_id}",
     *     security={ {"sanctum": {} }},
     *     summary="show apply item",
     *     tags={"apply","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="valid apply id",
     *       example=788,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="show apply item"
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @param int $id
     *
     * @return ApplyResource
     */
    public function show(ShowRequest $request)
    {
        $apply = Apply::where(['user_id' => Auth::id(), 'id' => $request->id])->with([
            'label',
            'lawyer',
            'accountant',
            'execution',
            'auditAgent',
            'family',
            'package',
            'applyLineup' => function (HasMany $q) {
                $q->with('lineup');
            }
        ])->without(['country','state','city'])->first();
        return (new ApplyResource($apply))->LangInfo($request->lang);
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
