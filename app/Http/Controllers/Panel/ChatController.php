<?php

namespace App\Http\Controllers\Panel;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\User;


class ChatController extends Controller
{
    protected $feature = 'chats';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request)
    {
//        return $this->getUserChatList();
        if ($request->ajax()) {
            return $this->getUserChatList();
        }
        else {
            return view('panel.chat.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
        $chat_count = Chat::Filter(request())->where(['is_support' => 0, 'is_read' => 0])->count();
        return success_true(['chat_count' => $chat_count]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request)
    {
        Chat::where(['user_id' => $request->user_id, 'is_support' => 0, 'is_read' => 0])->update(['is_read' => 1]);
        $chat = new Chat($request->only(['content', 'user_id']));
        $chat->is_support = 1;
        $chat->creator_id = Auth::Id();
        if ($request->hasFile('image')) {
            $url = $request->file('image')->store('uploads/chats', 'uploads');
            $chat->type = 'image';
            $chat->content = $url;
        }
        $chat->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id = user_id
     *
     * @return array
     */
    public function show($id)
    {
        return $this->getUserChatInfo($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return void
     */
    public function edit($id)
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
    }

    /**
     * @return JsonResponse
     */
    public function getUserChatList()
    {
        $result = [];
        $allChat = 0;
        //User::notRole(['superAdmin', 'admin', 'accounting', 'execution', 'execution188'])

        $users = User::Filter(request())->withCount([
            'chats' => function ($q) {
                $q->where(['is_support' => 0, 'is_read' => 0]);
            }
        ])->with([
            'chats' => function ($q) {
                $q->where(['is_support' => 0, 'is_read' => 0]);
            }
        ])->selectRaw("users.*, (SELECT MAX(created_at) from chats WHERE chats.user_id=users.id) as latest_message_on")
            ->orderBy('chats_count','DESC')->orderBy("latest_message_on", "DESC")->get();

        foreach ($users as $user) {
            $chat_count = $user->chats->count();
            $last_chat_message = !empty($user->chats[0]) ? $user->chats->first()->makeHidden([
                'id',
                'user_id',
                'is_support',
                'is_read',
                'content',
                'creator_id',
                'created_at',
                'updated_at'
            ]) : [];
            $allChat += $chat_count;
            $result[] = [
                'user_id'           => $user->id,
                'full_name'         => $user->full_name,
                'search_name'       => $user->first_name . ' ' . $user->last_name . ' ' . $user->en_first_name . ' ' . $user->en_last_name,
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


    public function getUserChatInfo($user_id)
    {
        $user = User::where(['id' => $user_id])->with([
            'chats' => function (HasMany $q) {
                $q->with(['creator', 'user'])->orderBy('id','ASC');
            }
        ])->first();
        $chat_list = [];
        foreach ($user->chats as $chat) {
            if ($chat->is_support) {
                $id = !empty($chat->creator) ? $chat->creator->id : __('Unknown');
                $full_name = !empty($chat->creator) ? $chat->creator->full_name : __('Unknown');
                $avatar_url = !empty($chat->creator) ? $chat->creator->avatar_url : __('Unknown');
            }
            else {
                $id = !empty($chat->user) ? $chat->user->id : __('Unknown');
                $full_name = !empty($chat->user) ? $chat->user->full_name : __('Unknown');
                $avatar_url = !empty($chat->user) ? $chat->user->avatar_url : __('Unknown');
            }
            $sender = ['id' => $id, 'full_name' => $full_name, 'avatar_url' => $avatar_url];
            $chat_list[] = [
                'id'         => $chat->id,
                'type'       => $chat->type,
                'content'    => $chat->full_content,
                'is_read'    => (boolean)$chat->is_read,
                'is_support' => (boolean)$chat->is_support,
                'time'       => $chat->time,
                'date'       => $chat->date,
                'full_date'  => $chat->full_date,
                'sender'     => $sender,
            ];
        }
        $result = [
            'id'           => $user->id,
            'full_name'    => $user->full_name,
            'mobile'       => $user->mobile,
            'country_code' => $user->country_code,
            'email'        => $user->email,
            'avatar_url'   => $user->avatar_url,
            'chat_list'    => $chat_list
        ];
        return success_true($result, 'ok');
    }
}
