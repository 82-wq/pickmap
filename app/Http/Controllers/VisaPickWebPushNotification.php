<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDeviceToken;
use App\Notifications\FirebaseWebPanelNotification;
use Illuminate\Http\Request;
use Illuminate\Bus\Queueable;
use Notification;

class VisaPickWebPushNotification extends Controller
{
    protected $title = '';
    protected $description = '';
    protected $url = '';
    protected $user_ids = [];

    public function __construct($title, $description, $url, $user_ids)
    {
        $this->title = $title;
        $this->description = $description;
        $this->url = $url;
        $this->user_ids = $user_ids;
    }

    static function Push($title, $description, $url, $user_ids)
    {
        $userIDS =$user_ids;
        $userDeviceTokens = [];
        foreach ($userIDS as $userID) {
            $fcmTokens = UserDeviceToken::query()->where(['user_id' => $userID])->pluck('token')->toArray();
            if (!empty($fcmTokens))
                $userDeviceTokens = array_merge($fcmTokens, $userDeviceTokens);
        }
        if (!empty($userDeviceTokens)) {
            Notification::sendNow(
                null,
                new FirebaseWebPanelNotification(
                    $userDeviceTokens,
                    $title,
                    $description,
                    $url
                ));
        }

    }
}
