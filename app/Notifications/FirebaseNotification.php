<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Kutia\Larafirebase\Messages\FirebaseMessage;

class FirebaseNotification extends Notification
{

    protected $title;
    protected $body;
    protected $fcmTokens = [];

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($fcmTokens,$title, $body, $icon = '',$image='',$url='')
    {
        $this->fcmTokens = $fcmTokens;
        $this->title = $title;
        $this->body = html_entity_decode(strip_tags($body));
        $this->icon = $icon;
        $this->image = $image;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     *
     * @return array
     */
    public function via($notifiable)
    {
        return ['firebase'];
    }

    public function toFirebase($notifiable)
    {
        return (new FirebaseMessage)
            ->withTitle($this->title)
            ->withBody($this->body)
            ->withImage($this->body)
            ->withIcon($this->body)
//            ->withClickAction('admin/notifications')
//            ->withPriority('high')
            ->asNotification($this->fcmTokens); // OR ->asMessage($deviceTokens);
    }


//    public function sendPush($token, $title, $body, $icon='', $image='', $url='')
//    {
//        $data = [
//            "to"           => $token,
//            'notification' => [
//                // https://firebase.google.com/docs/reference/fcm/rest/v1/projects.messages#notification
//                'title' => $title,
//                'body'  => $body,
//                'icon'  => $icon,
//                'image' => $image,
//                'url'   => $url,
//            ],
//            'data'         => [
//                'title' => $title,
//                'body'  => $body,
//                'icon'  => $icon,
//                'image' => $image,
//                'url'   => $url,
//            ],
//            'android'      => [
//                // https://firebase.google.com/docs/reference/fcm/rest/v1/projects.messages#androidconfig
//                'ttl'          => '3600s',
//                'priority'     => 'normal',
//                'notification' => [
//                    'title' => $title,
//                    'body'  => $body,
//                    'icon'  => $icon,
//                    'image' => $image,
//                    'url'   => $url,
//                    'color' => '#f45342',
//                ],
//            ],
//            'apns'         => [
//                // https://firebase.google.com/docs/reference/fcm/rest/v1/projects.messages#apnsconfig
//                'headers' => [
//                    'apns-priority' => '10',
//                ],
//                'payload' => [
//                    'aps' => [
//                        'alert' => [
//                            'title' => $title,
//                            'body'  => $body,
//                        ],
//                        'badge' => 42,
//                    ],
//                ],
//            ],
//            'webpush'      => [
//                // https://firebase.google.com/docs/reference/fcm/rest/v1/projects.messages#webpushconfig
//                'headers'      => [
//                    'Urgency' => 'normal',
//                ],
//                'notification' => [
//                    'title' => $title,
//                    'body'  => $body,
//                    'icon'  => $icon,
//                    'image' => $image,
//                    'url'   => $url,
//                ],
//            ],
//            'fcm_options'  => [
//                // https://firebase.google.com/docs/reference/fcm/rest/v1/projects.messages#fcmoptions
//                'analytics_label' => 'some-analytics-label'
//            ]
//        ];
//
//        $curl = curl_init();
//
//        curl_setopt_array($curl, array(
//            CURLOPT_URL            => 'https://fcm.googleapis.com/fcm/send',
//            CURLOPT_RETURNTRANSFER => true,
//            CURLOPT_ENCODING       => '',
//            CURLOPT_MAXREDIRS      => 10,
//            CURLOPT_TIMEOUT        => 0,
//            CURLOPT_FOLLOWLOCATION => true,
//            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
//            CURLOPT_CUSTOMREQUEST  => 'POST',
//            CURLOPT_POSTFIELDS     => json_encode($data),
//            CURLOPT_HTTPHEADER     => array(
//                'Content-Type: application/json',
//                'Authorization: key=AAAAEY0r0mM:APA91bHTNI9YDCv_fzdyf0TcugDsqSdcPkkugYVuB-w0nPb-LYe-XaKhJ_K9kEDoFaF97NtLJ5Rz0W_S60v5kyZat2upUzF6qTEKKWzvtvOHU06sQz5SBkmBCq4irjjqq4IM3W5xF2MX'
//            ),
//        ));
//
//        $response = curl_exec($curl);
//
//        curl_close($curl);
//        dd($response);
//
//    }
}
