<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\VisaConstant;
use App\Http\Requests\Api\Application\V3\Dashboard\IndexRequest;
use App\Http\Resources\Application\V3\Address\AddressResource;
use App\Http\Resources\Application\V3\Event\EventResource;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Application\V3\UserCurrentLocation\UserCurrentLocationResource;
use App\Http\Resources\Application\V3\Visa\VisaSummeryResource;
use App\Models\Apply;
use App\Models\Event;
use App\Models\EventRegister;
use App\Models\Motivational;
use App\Models\User;
use App\Models\UserCurrentLocation;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Address;


class DashboardController extends BaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('ApiLocalization');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/dashboard",
     *     security={ {"sanctum": {} }},
     *     tags={"dashboard","all"},
     *     @OA\Response(
     *         response=200,
     *         description="get address list"
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     *
     * @param Request $request
     *
     * @return AddressCollection
     */
    public function index(IndexRequest $request)
    {
        $return = [
            'today'        => $this->todayShow($request->lang),
            'motivational' => $this->randomMotivational($request->lang),
            'location' => $this->findLocation($request->user_id),
            'address' => $this->findLastAddressLocation($request->user_id),
            'event' => $this->findEvent($request->user_id),
            'visas' => $this->VisaList(),
            'faq'          => "https://visapickmap.com/api/v3/faq",
            'android'      => $this->androidVersion(),
            'ios'          => $this->iosVersion(),
            'user'          => $this->userInfo(),
        ];
        return success_true($return);
    }

    public function userInfo(){
        $user_id = auth()->user()->id;
        $user = User::where(['id'=>$user_id])->first();
        if($user) return new UserSummeryResource($user);
        return null;
    }
    public function androidVersion()
    {
        $version = 55;
        $forced = True;
        $maintenance = False;
        $maintenance_code = 757475;
        $message = __("Your application version is out of date. Please update it.");
        $url = "https://visapickmap.com/";
        $features = [
            "تغییر مشکلات تیکت",
        ];
        $result = [
            'version'          => $version,
            'forced'           => $forced,
            'url'              => $url,
            'message'          => $message,
            'features'         => $features,
            'maintenance'      => $maintenance,
            'maintenance_code' => $maintenance_code,
        ];
        return $result;
    }


    public function iosVersion()
    {
        $version = 55;
        $forced = True;
        $maintenance = False;
        $maintenance_code = 757475;
        $message = __("Your application version is out of date. Please update it.");
        $url = "https://visapickmap.com";
        $features = [
            "تغییر استایل منوها و تفکیک بخش آپلود مدارک",
        ];
        $result = [
            'version'          => $version,
            'forced'           => $forced,
            'url'              => $url,
            'message'          => $message,
            'features'         => $features,
            'maintenance'      => $maintenance,
            'maintenance_code' => $maintenance_code,
        ];
        return $result;
    }

    private function VisaList(){
        $list = Visa::where(['status' => 'active'])->orderBy('name','ASC')->get();
        if ($list) return VisaSummeryResource::collection($list);
        return null;
    }

    private function findEvent($userID){
        $events = Event::query()
            ->where(['is_active' => 1])
            ->whereNull('deleted_at')->select(['visa_id','label_id','id','is_for_visa','is_public'])->get();
        $EventArray = [];
        foreach ($events as $event){
//            if($event->is_public == 1){
//                array_push($EventArray,$event->id);
//            }else if($event->is_for_visa == 1){
//                //find user have apply with this visa id
//                $apply = Apply::where(['user_id' => $userID,'visa_id' => $event->visa_id])->first();
//                if($apply){
//                    array_push($EventArray,$event->id);
//                }
//            }elseif (!empty($event->visa_id) && !empty($event->label_id)){
//                //find user have apply with this visa id
//                $apply = Apply::where(['user_id' => $userID,'visa_id' => $event->visa_id,'label_id' => $event->label_id])->first();
//                if($apply){
//                    array_push($EventArray,$event->id);
//                }
//            }else{
                array_push($EventArray,$event->id);
//            }
        }


        $user = User::query()->where(['id'=>$userID])->first();
        if($user){
            $apply =  Apply::where(['user_id' => $userID])->count();
            $is_client = ($apply > 0);
        }else{
            $is_client = false;
        }

        if($is_client){
//            $hide_for_client = true;
            $events = Event::query()
                ->where(['is_active' => 1,'hide_for_client' => 0])
                ->whereIn('id',$EventArray)
                ->whereNull('deleted_at')->get();
        }else {
            $events = Event::query()
                ->where(['is_active' => 1])
                ->whereIn('id', $EventArray)
                ->whereNull('deleted_at')->get();
        }
//        $events = Event::query()
//            ->where(['is_active' => 1])
//            ->whereIn('id',$EventArray)
//            ->whereNull('deleted_at')->get();

        $arr = [];
        foreach ($events as $event){
            $userRegistered = EventRegister::query()->where(['user_id'=>$userID,'event_id'=>$event->id])->first();
                $newArr = [
                    'id' => (int) $event->id,
//                    'is_for_visa' => (boolean) $event->is_for_visa,
                    'is_active' => (boolean) $event->is_active,
                    'name' => $event->name,
                    'description' => $event->description,
                    'description_short' => shortText($event->description,50),
                    'start_date' => $event->show_start_date,
                    'start_date_jalali' => $event->start_date_jalali,
                    'end_date' => $event->show_end_date,
                    'end_date_jalali' => $event->end_date_jalali,
                    'day_ir' => $event->day_ir,
                    'day_aud' => $event->day_aud,
                    'start_time_ir' => $event->start_time_ir,
                    'end_time_ir' => $event->end_time_ir,
                    'start_time_aud' => $event->start_time_aud,
                    'end_time_aud' => $event->end_time_aud,
                    'link' => $event->link,
                    'user_registered' => !empty($userRegistered) ? true : false,
                ];
            array_push($arr,$newArr);
        }

        return $arr;
    }

    private function getUserApplies($userID){
        $applies = Apply::where(['user_id'=>$userID])->select(['id','user_id','visa_id','label_id'])->without(['user','visa','label','operator','package','state'])->get();
        $arr = [];
        foreach ($applies as $apply){
            $newArr = ['id'=>$apply->id,'visa_id'=>$apply->visa_id,'label_id'=>$apply->label_id,'user_id'=>$apply->user_id];
            array_push($arr,$newArr);
        }
        return $arr;
    }
    /**
     * @param $userID
     * @return UserCurrentLocationResource|null
     */
    private function findLocation($userID){
        if(!empty($userID)){
            $address = UserCurrentLocation::query()->where(['user_id'=>$userID])->with(['country','state','city'])->first();
            if($address)
                return new UserCurrentLocationResource($address);
        }
        return null;
    }
    /**
     * @param $userID
     * @return AddressResource|null
     */
    private function findLastAddressLocation($userID){
        $address = Address::query()->where(['user_id'=>$userID,'is_until_now' => 1])->with(['country','state','city'])->first();
        if($address)
            return new AddressResource($address);
        return null;
    }
    private function todayShow($lang)
    {
        $date = Carbon::now();
        $today = [];
        if ($lang == 'en') {
            $today['day_of_week'] = $date->locale('en_us')->isoFormat('dddd');
            $today['miladi_day'] = $date->locale('en_us')->isoFormat('D');
            $today['miladi_month'] = $date->locale('en_us')->isoFormat('MMM');
        }
        else {
            $today['day_of_week'] = $date->locale('fa_IR')->isoFormat('dddd');
            $today['miladi_day'] = $date->locale('fa_IR')->isoFormat('D');
            $today['miladi_month'] = $date->locale('fa_IR')->isoFormat('MMM');
        }
        $today['jalali_day'] = date_to_jdate($date->locale('fa_IR'),false,'%d');
        $today['jalali_month'] = date_to_jdate($date->locale('fa_IR'),false,'%B');
        return $today;
    }

    private function randomMotivational($lang = 'fa')
    {
        $Motivational = Motivational::query()->inRandomOrder()->first();
        if (!empty($Motivational)) {
            if ($lang == 'en') {
                $text = $Motivational->en_sentence;
            }
            else {
                $text = $Motivational->sentence;
            }
        }
        else {
            $text = NULL;
        }
        return $text;
    }

}
