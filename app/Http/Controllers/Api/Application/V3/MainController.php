<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Resources\Application\V3\CountryCollection;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Models\Country;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class MainController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->only([]);
    }

    /**
     * @OA\Get(
     *     path="/api/v3/main",
     *     security={ {"sanctum": {} }},
     *     description="<p dir='rtl' >دریافت ورژن اندروید و IOS و تقویم روز</p>",
     *     tags={"main","all"},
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

    public function appInformation()
    {
        $version_number = 66;
        $forced = True;
        $message = 'در نسخه جدید، رابط کاربری با طراحی به روز شده. استفاده از برنامه را آسان تر کرده است. این نسخه با تمام سایز ها و پلترفرمها سازگار است. تا کاربران در هر دستگاهی بتوانند به راحتی از آن استفاده کنند.';
        $url = "https://visapickmap.com/";
        // new  = جدید
        // optimization = بهینه سازی
        // debug = رفع ایراد
        $features = [
           ['type' => 'new','message' => 'اضافه کردن بخش های جدید به خانه'],
           ['type' => 'optimization','message' => 'برطرف کردن برخی مشکلات اپلیکشن'],
           ['type' => 'optimization','message' => 'برطرف کردن برخی مشکلات سرعت در اپلیکیشن'],
           ['type' => 'debug','message' => 'جهت بارگذاری مدارک برای سهولت بیشتر.'],
           ['type' => 'debug','message' => 'مشکلات مربوط به کندی سرعت برطرف شد.'],
        ];
        return success_true(
            [
                'version_number' => $version_number,
                'forced' => $forced,
                'message' => $message,
                'url' => $url,
                'features' => $features,
            ]
        );
    }
    public function index(Request $request)
    {
        $result = [
            'user'         => $this->userInfo($request),
            'lang'         => $request->lang,
            'faq'          => "https://visapickmap.com/api/v3/faq",
            'today'        => $this->todayShow($request->lang),
            'motivational' => MotivationalRandom($request->lang),
            'android'      => $this->androidVersion(),
            'ios'          => $this->iosVersion(),
        ];
        return success_true($result);
    }


    public function userInfo($request){
        if(Auth::guard('sanctum')->check()){
            $user_id = Auth::guard('sanctum')->user()->id;
            $user = User::where(['id'=>$user_id])->first();
            return $user ? new UserSummeryResource($user) : null;
        }
        return null;
    }
    /**
     * @OA\Get(
     *     path="/api/v3/areas",
     *     security={ {"sanctum": {} }},
     *     summary="این ریکوئست خیلی سنگینه",
     *     description="<font dir='rtl'  color='red'> لیست کشور ها به همراه شهر های آنها این Request بسیار سنگین است</font>",
     *     tags={"main","all"},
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
    public function Areas(Request $request)
    {
        $result = [
            'countries'    => $this->countries(),
        ];
        return success_true($result);
    }

    public function androidVersion()
    {
        $version = 71;
        $forced = True;
        $maintenance = False;
        $maintenance_code = 757475;
        $message = __("Your application version is out of date. Please update it.");
        $url = "https://visapickmap.com/";
        $features = [
            "تغییر مشکلات تیکت",
        ];
        $result = [
            'version_name'          => "4.0.0",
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
        $version = 71;
        $forced = True;
        $maintenance = False;
        $maintenance_code = 757475;
        $message = __("Your application version is out of date. Please update it.");
        $url = "https://visapickmap.com";
        $features = [
            "تغییر استایل منوها و تفکیک بخش آپلود مدارک",
        ];
        $result = [
            'version_name'          => "4.0.0",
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


    public function todayShow($lang)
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


    public function countries()
    {
        $countries = Country::query()->where('flag', 1)->select('id', 'name')->with([
            'states' => function ($q) {
                $q->select('id', 'country_id', 'name')->orderBy('name');
            },
        ])->orderBy('name')->get()->makeHidden(['show_is_visible', 'show_created_at', 'show_updated_at']);
        return new CountryCollection($countries);
        //        return $countries;
    }
}
