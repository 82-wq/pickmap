<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Models\Apply;
use App\Models\Bell;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Application\V3\BellCollection;
use App\Http\Resources\Application\V3\BellResource;
use App\Http\Requests\Api\Application\V3\Bell\ShowRequest;
use Illuminate\Routing\Controller as BaseController;

class BellController extends BaseController
{
	public function __construct()
	{
		$this->middleware('auth:sanctum');
	}

    /**
     * @OA\Get(
     *     path="/api/v3/bell",
     *     security={ {"sanctum": {} }},
     *     summary="get list of bells",
     *     tags={"bell","all"},
     *     @OA\Response(
     *         response=200,
     *         description="get bells list",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     */
	public function index(Request $request)
	{
        $open_applies = Apply::query()->where(['user_id'=>Auth::id(),'is_active'=>1])->pluck('id');
		$bells = Bell::query()->where(['user_id'=>Auth::id()])->whereIn('apply_id',$open_applies)->where('show_date','<=',Carbon::now())->orderBy('show_date','desc')->get();
		return (new BellCollection($bells))->LangInfo($request->lang);
	}

    /**
     * @OA\Get(
     *     path="/api/v3/bell/{bell_id}",
     *     security={ {"sanctum": {} }},
     *     summary="show list of bells",
     *     tags={"bell","all"},
     *     @OA\Parameter(
     *       name="bell_id",
     *       description="valid bell_id",
     *       example=7758,
     *       in="path",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *       name="is_read",
     *       description="when is_read id equal 1 update is_read to 1",
     *       example=1,
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get bells list",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     *
     * @param int $id
     *
     * @return BellResource
     */
    public function show(ShowRequest $request)
    {
        $bell = Bell::query()->where(['user_id'=>Auth::id(),'id'=>$request->id])->where('show_date','<=',Carbon::now())->first();

        // ! this condition is unsed and depricated
        if ($request->has('is_read') && $request->get('is_read') == 1){
            $bell->update(['is_read'=>1]);
        }

        // This line added to seen bell item in api
        $bell->update(['is_read'=>1]);
        // end

        return (new BellResource($bell))->LangInfo($request->lang);
    }

}
