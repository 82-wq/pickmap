<?php

namespace App\Http\Controllers\Api\Application\V3;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Cache;
use Spatie\GoogleCalendar\Event;

class GoogleCalendarController extends BaseController
{

    private $lang;

    /**
     * @OA\Get(
     *     path="/api/v3/google-calendar/get-events",
     *     security={ {"sanctum": {} }}, 
     *     tags={"main","all"},
     *     @OA\Parameter(
     *       name="lang",
     *       example="fa",
     *       in="header",
     *       required=true,
     *       @OA\Schema(type="string"),
     *      ),  
     *     @OA\Response(
     *         response=200,
     *         description="get response",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )  
     * )
     */    
    public function getEvents()
    {
        $this->lang = request()->header('lang');
        

        $events = Cache::get('googleEvents');
        if (!$events) 
        {
            $events = Event::get();
            Cache::put('googleEvents',$events,now()->addHours(6));        
        }
//        return $events;
        $eventsFa = [];
        $eventsEn = [];
        for ($count = 0; $count < 10; $count++) {
            if (!isset($events[$count]))
                break;
            if ($events[$count]->googleEvent->colorId == 9) {
                $data = $this->render($events[$count]);
                if (!empty($data)){
                    array_push($eventsFa, $data);
                }
            } else {
                $data = $this->render($events[$count]);
                if (!empty($data)){
                    array_push($eventsEn, $data);
                }
            }
        }

        if ($this->lang == 'en') {
            return $this->returnResponse($eventsEn);
        } elseif ($this->lang == 'fa') {
            return $this->returnResponse($eventsFa);
        } else {
            $data = ['eventsEn' => $eventsEn, 'eventsFa' => $eventsFa];
            return $this->returnResponse($data);
        }
    }

    private function returnResponse($data) {
        return ['data' => $data, 'status' => 'success', 'message' => ''];
    }

    private function render($event)
    {
        if (strtotime("now") < strtotime($event->googleEvent->end->dateTime)) {
            $data['summary'] = $event->googleEvent->summary;
            $data['created'] = $event->googleEvent->created;
            $data['description'] = $event->googleEvent->description;
            $data['htmlLink'] = $event->googleEvent->htmlLink;
            $data['location'] = $event->googleEvent->location;
            $data['colorId'] = $event->googleEvent->colorId;
            $data['dateAgo'] = Null;
            $data['start'] = [];
            $data['end'] = [];

            $startMel = $this->changeTimeZone($event->googleEvent->start->dateTime, 'Australia/Melbourne');
            $startTeh = $this->changeTimeZone($event->googleEvent->start->dateTime, 'Asia/Tehran');
            $endMel = $this->changeTimeZone($event->googleEvent->end->dateTime, 'Australia/Melbourne');
            $endTeh = $this->changeTimeZone($event->googleEvent->end->dateTime, 'Asia/Tehran');

            if (strtotime("now") > strtotime($event->googleEvent->start->dateTime) && strtotime("now") < strtotime($event->googleEvent->end->dateTime)) {
                $DateAgo = request()->header('lang') == 'en' ? " On going" : " در حال برگزاری";
            }
            elseif (strtotime($event->googleEvent->start->dateTime) <= strtotime('+8 days')) {
                $DateAgo = getDateInterval($event->googleEvent->start->dateTime, request()->header('lang'));
            }
            else {
                $DateAgo = Null;
            }
            $data['dateAgo'] = $DateAgo;
            array_push($data['start'], $startTeh);
            array_push($data['start'], $startMel);
            array_push($data['end'], $endTeh);
            array_push($data['end'], $endMel);

            return $data;
        }
        return Null;
    }

    private function changeTimeZone($dateTime, $dateTimeZone)
    {
        date_default_timezone_set($dateTimeZone);
        $showDate = Null;
        $showTime = Null;

        if ($dateTimeZone == 'Australia/Melbourne')
            $showDate = date("D d M", strtotime($dateTime));
        $showTime = date("H:i", strtotime($dateTime));
        if ($dateTimeZone == 'Asia/Tehran'){
            $showDate = date_to_jdate($dateTime,false,'%A %d %B');
            //$showDate = "یکشنبه 14 اردیبهشت";
            $showTime = date("H:i", strtotime($dateTime));
        }



        if ($this->lang == 'fa') {
            if ($dateTimeZone == 'Australia/Melbourne')
                $city = 'ملبورن';
            if ($dateTimeZone == 'Asia/Tehran')
                $city = 'تهران';

        } else if ($this->lang == 'en') {
            if ($dateTimeZone == 'Australia/Melbourne')
                $city = 'Melbourne';
            if ($dateTimeZone == 'Asia/Tehran')
                $city = 'Tehran';

        }

        $date['date'] = null;
        $date['show_date'] = $showDate;
        $date['show_time'] = $showTime;
        $date['time_zone'] = $dateTimeZone;
        $date['city'] = $city;

        return $date;
    }

}
