<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Push;
use App\Models\User;
use App\Models\UserDeviceToken;
use App\Notifications\FirebaseWebPanelNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Kutia\Larafirebase\Services\Larafirebase;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Notification;

class WebPushController extends Controller
{
    protected $title = '';
    protected $description = '';
    protected $url = '';

    public function __construct() {}

    public function VisaPickPushNotification() {}

    public function notification(Request $request)
    {
        //        $request->validate([
        //                               'title'=>'required',
        //                               'message'=>'required'
        //                           ]);

        try {
            //            $fcmTokens = User::whereNotNull('fcm_token')->pluck('fcm_token')->toArray();
            //            $fcmTokens = auth()->user()->fcm_token;
            $user_id = auth()->user()->id;
            $fcmTokens = UserDeviceToken::query()->where(['user_id' => $user_id])->pluck('token')->toArray();

            if (!empty($fcmTokens)) {
                Notification::send(null, new FirebaseWebPanelNotification($fcmTokens, 'Register on notification', 'now you can get new news from notification'));
            }


            /* or */

            //            auth()->user()->notify(new FirebaseWebPanelNotification($fcmTokens,'Title','Content'));

            /* or */

            //            Larafirebase::withTitle($request->title)
            //                ->withBody($request->message)
            //                ->sendNotification($fcmTokens);

            return success_true('success', 'Notification Sent Successfully!!');

        } catch (\Exception $e) {
            report($e);
            return success_true('error', 'Something goes wrong while sending notification.');
        }
    }

    public function updateToken(Request $request)
    {
        try {
            $user_id = auth()->user()->id;
            $check = UserDeviceToken::query()->where(['user_id' => $user_id, 'token' => $request->token])->first();
            if (empty($check)) {
                UserDeviceToken::query()->insert(
                    [
                        'user_id' => $user_id,
                        'token' => $request->token
                    ]
                );
            }
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false], 500);
        }
    }

    public function updateTokenWebApp(Request $request)
    {
        try {
            $user_id = auth()->user()->id;
            DB::table('personal_access_tokens')->insert(
                [
                    'tokenable_type' => '',
                    'tokenable_id' => $user_id,
                    'name' => 'web,web,web,web',
                    'token ' => auth()->user()->currentAccessToken()->id,
                    'notification_token ' => $request->token,
                    'abilities ' => '[*]',
                ]
            )
                ->where(['notification_token' => $request->token])->update(['notification_token' => Null]);
            auth()->user()->tokens()->where('id', auth()->user()->currentAccessToken()->id)->update(['notification_token' => $request->notification_token]);
            $check = UserDeviceToken::query()->where(['user_id' => $user_id, 'token' => $request->token])->first();
            if (empty($check)) {
                UserDeviceToken::query()->insert(
                    [
                        'user_id' => $user_id,
                        'token' => $request->token
                    ]
                );
            }
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['success' => false], 500);
        }
    }

    public function registration(Request $request)
    {
        $user = User::find(auth()->user()->id);
        $user->updatePushSubscription('Visapickmap-panel', $key = null, $token = null, $contentEncoding = null);
    }
}
