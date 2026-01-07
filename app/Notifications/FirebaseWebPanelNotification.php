<?php

namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Kutia\Larafirebase\Messages\FirebaseMessage;

class FirebaseWebPanelNotification extends Notification
{
//    use Queueable;
    protected $title;
    protected $body;
    protected $url;
    protected $fcmTokens = [];

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($fcmTokens,$title, $body,$url)
    {
        $this->fcmTokens = $fcmTokens;
        $this->title = $title;
        $this->body = html_entity_decode(strip_tags($body));
//        $this->icon = $icon;
//        $this->image = $image;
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
//            ->withImage('https://visapickmap.com/assets/images/icon/android-icon-192x192.png')
            ->withIcon('https://visapickmap.com/assets/images/icon/android-icon-192x192.png')
            ->withSound('default')
            ->withClickAction($this->url?$this->url:'https://visapickmap.com')
            ->withPriority('high')
            ->asNotification($this->fcmTokens); // OR asNotification // asMessage
    }

}
