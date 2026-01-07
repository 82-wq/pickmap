<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Resources\Application\V3\ChatCollection;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;


class ChatController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/chat",
     *     security={ {"sanctum": {} }}, 
     *     summary="show list of chats",
     *     tags={"chat","all"},
     *     @OA\Parameter(
     *       name="page",
     *       description="the page numner",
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
        $page = !empty($request->page) ? $request->page : 1;
        $take = 15;
        Chat::query()->where(['user_id' => Auth::Id(), 'is_support' => 1, 'is_read' => 0])->update(['is_read' => 1]);
        $result = Chat::query()->where('user_id', Auth::Id())->skip(($page - 1) * $take)->take($take)->orderBy('id', 'DESC')->get()->makeHidden([
            'user_id',
            'created_at',
            'updated_at'
        ]);
        return new ChatCollection($result);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/chat",
     *     security={ {"sanctum": {} }}, 
     *     description="
     *      If the type value is equal to imgae, the content value is attached to the end of the url, and if file
            The file sent will be given priority
          ",
     *     summary="store chat",
     *     tags={"chat","all"},
     *     @OA\Parameter(
     *       name="type",
     *       description="sending content type",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string",enum={"text", "image"},default="text")
     *     ),
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="image",
     *                      type="array",
     *                      @OA\Items(type="string", format="binary")
     *                  )
     *              )
     *          )   
     *      ),
     *     @OA\Parameter(
     *       name="content",
     *       description="the content text",
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="store chat is successfully",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */
    public function store(Request $request)
    {
        $chat = new Chat($request->only(['type', 'content']));
        $chat->user_id = Auth::Id();
        if ($request->hasFile('image')) {
            $url = $request->file('image')->store('uploads/chats', 'uploads');
            $chat->type = 'image';
            $chat->content = $url;
        }
        $chat->save();
        return success_true('پیام شما با موفقیت ارسال شد');
    }

    public function getCountAndList(Request $request)
    {
        $result = [];
        $allChat = 0;
        $users = User::query()->notRole(['superAdmin', 'admin', 'accounting', 'execution', 'execution188'])->withCount([
            'chats' => function ($q) {
                $q->where(['is_support' => 0, 'is_read' => 0]);
            }
        ])->with([
            'chats' => function ($q) {
                $q->where(['is_support' => 0, 'is_read' => 0]);
            }
        ])->get()->sortByDesc('chats_count')->take(10);

        //        return $users;
        foreach ($users as $user) {
            $chat_count = $user->chats->count();
            $last_chat_message = !empty($user->chats[0]) ? $user->chats->first()->makeHidden(['id', 'user_id', 'is_support', 'is_read', 'creator_id', 'created_at', 'updated_at']) : [];
            $allChat += $chat_count;
            $result[] = [
                'user_id'           => $user->id,
                'full_name'         => $user->full_name,
                'avatar_url'        => $user->avatar_url,
                'chat_count'        => $chat_count,
                'last_chat_message' => $last_chat_message
            ];
        }
        $result = [
            'chat_count' => $allChat,
            'chat_list'  => $result,
        ];
        return success_true($result, 'نتایج بدست آمده');
    }
}
