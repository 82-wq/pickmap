<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Push;
use Illuminate\Http\Request;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushController extends Controller
{
    public function index(){
        $webPush = new WebPush([
            'VAPID' => [
                'subject' => url('/'),
                "publicKey" => env('WEB_PUSH_PUBLIC_KEY'),
                "privateKey" => env('WEB_PUSH_SECRET_KEY'),
            ]
        ]);
        $pushs = Push::query()->get();
        foreach ($pushs as $push) {
            $subscription = Subscription::create(json_decode($push->pushdata, true));
            $response = $webPush->sendOneNotification($subscription, json_encode([
                'title' => 'پیام جدید', 'operator_id' => request()->get('operator_id'),
                'body' => 'کیلیک کنید و برسی کنید', 'url' => route('ticket.index')]));
        }
    }

    public function store(Request $request){
        Push::query()->create(['pushdata' => $request->subscription]);
    }
}
