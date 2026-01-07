<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Resources\Application\V3\ChatCollection;
use App\Http\Resources\Application\V3\StoryResource;
use App\Models\Chat;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;


class StoryController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/stories",
     *     security={ {"sanctum": {} }},
     *     summary="show list of chats",
     *     tags={"chat","all"},
     *     @OA\Parameter(
     *       title="page",
     *       content="the page numner",
     *       example=1,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="get chats list",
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
        $data = Story::query();
        $data = $data->whereNull('deleted_at');
        $data = $data->orderBy('sort','ASC');
        $data = $data->get();
        return  success_true(StoryResource::collection($data));
    }


}
