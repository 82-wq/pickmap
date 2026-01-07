<?php

namespace App\View\Components;

use App\Models\Chat;
use Illuminate\View\Component;

class ChatCard extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $chat = Chat::query()->where(['is_support' => 0, 'is_read' => 0])->count();
        return view('panel.chat.chat-card',['chat'=>$chat]);
    }
}
