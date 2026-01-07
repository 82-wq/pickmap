<?php
// composer dump-autoload
use App\Http\Controllers\Pkg\UploadFileController;
use App\Models\Apply;
use App\Models\Motivational;
use App\Models\Permission;
use App\Models\Role;
use App\Traits\MakeActiveButtonTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;


function websocket_encode($message) {
    $length = strlen($message);
    if ($length <= 125) {
        return chr(129) . chr($length) . $message; // اصلاح کد در این خط
    } elseif ($length > 125 && $length < 65536) {
        return chr(129) . chr(126) . pack('n', $length) . $message; // اصلاح کد در این خط
    } else {
        return chr(129) . chr(127) . pack('N', 0) . pack('N', $length) . $message; // اصلاح کد در این خط
    }
}
function websocket_decode($data) {
    // اول 1 بایت را برای پیدا کردن حالت (opcode) و اینکه پیام نهایی است یا نه
    $firstByte = ord($data[0]);
    $opcode = $firstByte & 0xf; // 4 بیت آخر

    // دوم 1 بایت را برای پردازش طول پیام
    $secondByte = ord($data[1]);
    $masked = ($secondByte & 0x80) >> 7; // 1 بیت اول
    $length = $secondByte & 0x7f; // 7 بیت آخر

    // اگر طول از 0 تا 125 باشد، مستقیم استفاده می‌شود
    if ($length === 126) {
        // اگر طول 126 باشد، دو بایت طول استفاده می‌شود
        $length = unpack('n', substr($data, 2, 2))[1];
        $mask_start = 4; // چرا که 2 بایت بعدی به طول اختصاص داده شده است
    } elseif ($length === 127) {
        // اگر طول 127 باشد، 8 بایت طول استفاده می‌شود
        $length = unpack('N', substr($data, 2, 8))[1];
        $mask_start = 10; // چرا که 8 بایت بعدی به طول اختصاص داده شده است
    } else {
        $mask_start = 2; // هیچ کدام، پس از 1 بایت دیگر چیزی نداریم
    }

    // اگر پیام ماسک شده باشد
    if ($masked) {
        // ماسک 4 بایت
        $mask = substr($data, $mask_start, 4);
        $message = '';
        for ($i = $mask_start + 4; $i < strlen($data); $i++) {
            $message .= $data[$i] ^ $mask[($i - $mask_start - 4) % 4]; // دی‌اکد کردن
        }
    } else {
        // بدون ماسک
        $message = substr($data, $mask_start);
    }

    return $message;
}

function date_to_jdate($date, $fa = TRUE, $format = 'Y/m/d')
{
    if(empty($date)) return null;
    // $dateExampel = 2018-09-26 15:00:00
    $result = Jalalian::forge(strtotime($date))->format($format);
    if ($fa) {
        return CalendarUtils::convertNumbers($result);
    }
    else {
        return $result;
    }
}

function convert_date_to_jalali($date, $format='Y-m-d'){
    return !empty($date) ? jdate($date)->format('Y-m-d') : null;
}

function jdate_to_date($date, $fa = TRUE, $format = 'Y-m-d H:i:s')
{
    // $dateExampel = 1394/11/25 15:00:00
    $result = CalendarUtils::createCarbonFromFormat('Y/m/d H:i:s', $date)->format($format);
    if ($fa) {
        return CalendarUtils::convertNumbers($result);
    }
    else {
        return $result;
    }
}

function jdate_ago($date, $fa = TRUE)
{
    // $dateExampel = 2018-09-26 15:00:00
    $result = Jalalian::forge(strtotime($date))->ago();
    if ($fa) {
        return CalendarUtils::convertNumbers($result);
    }
    else {
        return $result;
    }
}

function date_ago($date, $lang = 'en')
{
    $date1 = new DateTime();
    $date2 = new DateTime($date);
    $interval = $date1->diff($date2);
//            return $interval;
    $text = '';
    if ($interval->y > 0) {
        $text = $lang == 'en' ? $interval->y . " Years ago" : $interval->y . " سال پیش";
    }
    elseif ($interval->m > 0) {
        $text = $lang == 'en' ? $interval->m . " Months ago" : $interval->m . " ماه پیش";
    }
    elseif ($interval->d > 0) {
        $text = $lang == 'en' ? $interval->d . " Days ago" : $interval->d . " روز پیش";
    }
    elseif ($interval->h > 0) {
        $text = $lang == 'en' ? $interval->h . " Hours ago" : $interval->h . " ساعت پیش";
    }
    elseif ($interval->i > 0) {
        $text = $lang == 'en' ? $interval->i . " Minutes ago" : $interval->i . " دقیقه پیش";
    }
    elseif ($interval->s > 0) {
        $text = $lang == 'en' ? $interval->s . " Seconds ago" : $interval->s . " ثانیه پیش";
    }
    return $text;
}

function getDateInterval($date, $lang = 'en')
{
    $date1 = new DateTime();
    $date2 = new DateTime($date);
    $interval = $date1->diff($date2);
//            return $interval;
    $text = '';
    if ($interval->d > 0) {
        $text = $lang == 'en' ? $interval->d . " Days away" : $interval->d . " روز دیگر";
    }
    elseif ($interval->h > 0) {
        $text = $lang == 'en' ? $interval->h . " Hours away" : $interval->h . " ساعت دیگر";
    }
    elseif ($interval->i > 0) {
        $text = $lang == 'en' ? $interval->i . " Minutes away" : $interval->i . " دقیقه دیگر";
    }
    return $text;
}



function convertNumbers($English_Number)
{
    $Persian_Number = str_replace(['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], [
        '۰',
        '۱',
        '۲',
        '۳',
        '۴',
        '۵',
        '۶',
        '۷',
        '۸',
        '۹'
    ], $English_Number);
    return $Persian_Number;
}


function money_helper($money,$type)
{
    $money = strrev($money);
    $money = chunk_split($money, 3, ',');
    $money = trim(strrev($money), ',');
    if ($type == 'Dollar') {
        return '<span dir="ltr">$'.$money .'</span>';
    }
    elseif ($type == 'Rial') {
        return '<span dir="rtl">'. $money . '<span class="text-muted font-14 ps-1">'.__("Rial").'</span>' .'</span>';
    }
    else{
        return $money;
    }
}


function is_expert($data_type = NULL)
{
    if (in_array('expert', Auth::User()->getRoleNames()->toArray())) {
        if (!empty($data_type)) {
            $apply = Apply::query()->select('id', 'user_id', 'visa_id')->where('expert_id', Auth::Id())->get();
            if ($data_type == 'visa_ids') {
                $ids = $apply->pluck('visa_id');
            }
            elseif ($data_type == 'user_ids') {
                $ids = $apply->pluck('user_id');
            }
            elseif ($data_type == 'apply_ids') {
                $ids = $apply->pluck('id');
            }
            else {
                $ids = [];
            }
            return $ids;
        }
        else {
            return TRUE;
        }
    }
    else {
        return FALSE;
    }
}

function makeButton($id, $baseRoute, $methods)
{
    return MakeActiveButtonTrait::makeButton($id, $baseRoute, $methods);
}

function noImage($query = '')
{
    return url('/uploads/noimage.jpg') . $query;
}

function preDollar($string)
{
    return '$' . $string;
}

function setSlug($impute = NULL)
{
    return str_replace(' ', '-', strtolower($impute));
}

function UserCustomFormat($datepicker = false)
{
    $groups = ['d/m/Y' => 'dd/mm/yyyy', 'Y/m/d' => 'yyyy/mm/dd', 'd-m-Y' => 'dd-mm-yyyy', 'Y-m-d' => 'yyyy-mm-dd'];
    if (!empty(Auth::User()->format_date)) {
        $format = Auth::User()->format_date;
    }
    else {
        $format = 'Y/m/d';
    }
    if ($datepicker) {
        return isset($groups[$format]) ? $groups[$format] : NULL;
    }
    else {
        return $format;
    }
}

function changeDateFormat($date, $format = 'Y-m-d H:i:s',$createFromFormat = 'Y-m-d H:i:s')
{
    if (!empty(Auth::User()->timezone)) {
        $timezone = Auth::User()->timezone;
    }
    else {
        $timezone = 'Asia/Tehran';
    }
    if (!empty($date)) {
        $result = Carbon::createFromFormat($createFromFormat, $date)->setTimezone($timezone)->format($format);
        return $result;
    }
    else {
        return NULL;
    }
}

function success_true($result = NULL, $message = NULL)
{
    return (new JsonResponse([
        'data'    => $result,
        'status'  => 'Success',
        'message' => $message,
    ]));
}

function success_false($errors = NULL, $message = Null, $code = 422)
{
    $message = !empty($message) ? $message : __("Your data is not validated correctly");
    return new JsonResponse([
        'status'  => 'Error',
        'message' => $message,
        'errors'  => $errors,
    ], $code);
}

function unauthorized()
{
    return new JsonResponse([
        'status'  => 'unAuthorized',
        'message' => 'اعتبار سنجی کاربری شما نا معتبر میبشد',
    ], 401);
}

function unVlidation($errors = NULL)
{
    return new JsonResponse([
        'status'  => 'unVlidation',
        'message' => 'اعتبار سنجی داده های شما صحیح نیست',
        'errors'  => ['ohh' => [$errors]],
    ], 422);
}

function access_denied()
{
    return new JsonResponse([
        'status'   => 'accessDenied',
        'messages' => 'شما به این قسمت دسترسی ندارید',
    ], 403);
}

function notfound()
{
    return new JsonResponse([
        'status'   => 'notFound',
        'messages' => 'نتیجه درخواست شما یافت نشد',
    ], 404);
}

//function SelectConstantList($list, $name, $selected = [], $type = 'html')
//{
//    $groups = json_encode($list);
//    if ($type == 'json') {
//        return $groups;
//    }
//    elseif ($type == 'text') {
//        $result = isset($groups[$selected]) ? $groups[$selected] : NULL;
//        return $result;
//    }
//    else {
//        $text = '<select name="' . $name . '" class="form-control select2" data-toggle="select2" >';
//        foreach ($list as $key => $value) {
//            if (!empty($selected) && in_array($value, $selected)) {
//                $text .= '<option selected value="' . $value . '">' . __($value) . '</option>';
//            }
//            else {
//                $text .= '<option value="' . $value . '">' . __($value) . '</option>';
//            }
//        }
//        $text .= '</select>';
//        return $text;
//    }
//}

function RoleList($selected = [], $type = 'html')
{
    $groups = Role::query()->orderBy('id', 'ASC')->get();
    if ($type == 'json') {
        return $groups;
    }
    elseif ($type == 'text') {
        $result = isset($groups[$selected]) ? $groups[$selected] : NULL;
        return $result;
    }
    else {
        $text = '<select name="roles[]" id="roles" class="form-control select2" data-toggle="select2" multiple>';
        foreach ($groups as $key => $value) {
            if (in_array($value['id'], $selected)) {
                $text .= '<option selected value="' . $value['id'] . '">' . $value['name'] . '</option>';
            }
            else {
                $text .= '<option value="' . $value['id'] . '">' . $value['name'] . '</option>';
            }
        }
        $text .= '</select>';
        return $text;
    }
}

function MotivationalRandom($lang = 'fa')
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


function PermissionList($selected = [], $type = 'html')
{
    $groups = Permission::query()->orderBy('id', 'ASC')->get();
    if ($type == 'json') {
        return $groups;
    }
    elseif ($type == 'text') {
        $result = isset($groups[$selected]) ? $groups[$selected] : NULL;
        return $result;
    }
    else {
        //		$text = '<select name="permissions[]" id="permissions" class="form-control select2" data-toggle="select2" multiple>';
        $text = '<select name="permissions[]" id="pre-selected-options" class="multi-select w-50"  multiple="multiple">';
        foreach ($groups as $key => $value) {
            if (in_array($value['id'], $selected)) {
                $text .= '<option selected value="' . $value['id'] . '">' . $value['name'] . '</option>';
            }
            else {
                $text .= '<option value="' . $value['id'] . '">' . $value['name'] . '</option>';
            }
        }
        $text .= '</select>';
        return $text;
    }
}

//function UserListRole($role, $name, $selected = '', $type = 'html', $filter = false)
//{
//    $groups = User::query()->whereHas('roles', function ($q) use ($role) {
//        $q->where('name', $role);
//    })->orderBy('id', 'ASC')->get();
//    if ($type == 'json') {
//        return $groups;
//    }
//    elseif ($type == 'text') {
//        $result = isset($groups[$selected]) ? $groups[$selected] : NULL;
//        return $result;
//    }
//    else {
//        $text = '<select name="' . $name . '" id="' . $name . '" class="form-control select2" data-toggle="select2">';
//        foreach ($groups as $key => $value) {
//            if (!empty($selected) && $value == $selected) {
//                $text .= '<option selected value="' . $value['id'] . '">' . $value['full_name'] . '</option>';
//            }
//            else {
//                $text .= '<option value="' . $value['id'] . '">' . $value['full_name'] . '</option>';
//            }
//        }
//        $text .= '</select>';
//        return $text;
//    }
//}

function flash($message, $type)
{
    session()->flash('flash_message', ['message' => $message, 'type' => $type]);
}

function AjaxParam($request)
{
    $limit = $request->length;
    $start = $request->start;
    if (!empty($request->order['column'])) {
        $order = $request->order['column'];
    }
    elseif (!empty($request->columns[$request->order[0]['column']]['data'])) {
        $order = $request->columns[$request->order[0]['column']]['data'];
    }
    else {
        $order = 'id';
    }
    if (!empty($request->order[0]['dir'])) {
        $dir = $request->order[0]['dir'];
    }
    else {
        $dir = $request->order['dir'];
    }
    $draw = !empty($request->draw) ? $request->draw : 0;
    return ['limit' => $limit, 'start' => $start, 'order' => $order, 'dir' => $dir, 'draw' => $draw];
}

function MagicQuery($columns, $request, $default)
{
    $data = [];
    $booleanColumns = [
        'is_visible',
        'more_info',
        'is_send_alert',
        'can_change_theme',
        'can_change_theme_details',
        'is_head',
        'flag',
        //'number_of_share',
        'have_registration_name',
        'is_until_now',
        'is_active',
        'is_rejected',
        'has_assessment',
        'appraiser_organization_has_comment',
        'study_by_research',
        'main_application_188',
        'is_pose',
    ];
    $booleanColumnsApi = [
        'is_education_force',
        'has_education',
        'is_work_experience_force',
        'has_work_experience',
        'is_language_certificate_force',
        'is_future',
        'is_rejected',
        'has_assessment',
        'is_until_now',
        'has_insurance',
        'is_active',
        'is_pose',
    ];

    $mediaFiledName = ['image' ,'logo' ,'cover' ,
                        'campus' ,'thumb' ,'avatar' ,'file', 'action_plan_file',
                        'template_file','packages_image'];

    foreach ($columns as $value) {
        if ($value == 'password') {
            $password = '';
            if (!empty($default->get('password'))) {
                $password = $default->get('password');
            }
            if (!empty($request->get('password'))) {
                $password = Hash::make($request->get('password'));
            }
            $data[$value] = $password;
        }elseif ($value == 'create_user_id' || $value == 'creator_id' || $value == 'expert_id') {
            $data[$value] = !empty($default->get($value)) ? $default->get($value) : $request->get($value,Auth::id());
        }
        elseif ($value == 'api_token') {
            $data[$value] = !empty($default->get('api_token')) ? $default->get('api_token') : Str::random('256');
        }
        elseif ($value == 'slug') {
            $data[$value] = setSlug($request->get('name', $default->get('name', NULL)));
        }
        elseif ($value == 'uuid') {
            $data[$value] = uuid();
        }
        elseif (in_array($value, $booleanColumns)) {
            $data[$value] = !empty($request->get($value)) ? TRUE : FALSE;
        }
        elseif (in_array($value, $booleanColumnsApi)) {
            if($request->has($value)){
                $data[$value] = is_null($request->get($value)) ? null : ($request->get($value) >= 1);
            }else{
                $data[$value] = $default->get($value);
            }
        }
        elseif (in_array($value,$mediaFiledName)) {
            $data[$value] = MagicUpload($value, $request, $default);
        }
        elseif ($request->get($value) === 'NULL'){
            $data[$value] = NULL;
        }
        else {
            $data[$value] = $request->get($value, $default->get($value, NULL));
        }
    }
    return $data;
}

// function MagicUpload($field, $request, $default)
// {
//     $url = $default->get($field);
//     if (!empty($default->get($field)) && $request->hasFile($field)) {
//         Storage::disk('uploads')->delete($default->get($field));
//     }
//     if ($request->hasFile($field)) {
//         $url = $request->file($field)->store('uploads/' . $field, ['disk' => 'uploads']);
//     }
//     return $url;
// }

function MagicUpload($field,$request, $default)
{
    $url = $default->get($field);
    if ((!empty($default->get($field)) && $request->hasFile($field))
        || (isset($request->is_web) && $request->file && !empty($default->get($field)))) {
        Storage::disk('uploads')->delete($default->get($field));
    }
    if (!empty($request->file($field)) || $request->hasFile($field) || ($request->is_web && $request->file)) {
        // for some times give file content no file part
        $fileRequest = $request->is_web ? $request->file : $request->file($field);

        $url = $fileRequest->store('uploads/' . date('Ym'), ['disk' => 'uploads']);

//        $file = UploadFileController::upload($fileRequest);
//        $url = $file ? $file['url'] : null;
    }

    return $url;
}


function MagicOld($attribute, &$mixed)
{
    $value = '';
    if (isset($mixed)) {
        $value = $mixed->{$attribute};
    }
    $result = old($attribute, $value);
    return $result;
}


function MagicSync($array, $field = 'value')
{
    $res = [];
    if (!empty($array)) {
        foreach ($array as $key => $value) {
            $res[$key] = [$field => $value];
        }
    }
    return $res;
}

function NumberToSort($selected)
{
    $groups = [
        '1'  => 'اول',
        '2'  => 'دوم',
        '3'  => 'سوم',
        '4'  => 'چهارم',
        '5'  => 'پنجم',
        '6'  => 'ششم',
        '7'  => 'هفتم',
        '8'  => 'هشتم',
        '9'  => 'نهم',
        '10' => 'دهم',
        '11' => 'یازدهم',
        '12' => 'دوازدهم',
        '13' => 'سیزدهم',
        '14' => 'چهاردهم',
        '15' => 'پانزدهم',
        '16' => 'شانزدهم',
        '17' => 'هفدهم',
        '18' => 'هجدهم',
        '19' => 'نوزدهم',
        '20' => 'بیستم',
        '21' => 'بیست و یکم',
        '22' => 'بیست و دوم',
        '23' => 'بیست و سوم',
        '24' => 'بیست و چهارم',
        '25' => 'بیست و پنجم',
        '26' => 'بیست و ششم',
        '27' => 'بیست و هفتم',
        '28' => 'بیست و هشتم',
        '29' => 'بیست و نهم',
        '30' => 'سی ام',
    ];
    $result = isset($groups[$selected]) ? $groups[$selected] : $selected;
    return $result;
}


function formatBytes($bytes, $precision = 0)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    // Uncomment one of the following alternatives
    $bytes /= pow(1024, $pow);
    //	 $bytes /= (1 << (10 * $pow));
    return round($bytes, $precision) . ' ' . $units[$pow];
}


function getApplyId($user_id, $visa_id)
{
    $apply = Apply::query()->where(['user_id' => $user_id, 'visa_id' => $visa_id])->first();
    if (!empty($apply)) {
        return $apply->id;
    }
    else {
        return '';
    }
}


function checkBack($type, $route = '', $customMessageText = 'No Message', $customMessageColor = 'success')
{
    if ($type == 'customMessage') {
        $message = $customMessageText;
    }
    else {
        $message = ($type == 'store' ? "created successfully" : ($type == 'update' ? "updated successfully" : "delete successfully"));
    }
    if (request()->ajax()) {
        if ($customMessageColor == 'danger') {
            return success_false([[__($message)]], __('mission accomplished'));
        }
        else {
            return success_true([], __($message));
        }
    }
    else {
        flash(__($message), $customMessageColor);
        if (!empty(request()->get("redirectBack"))) {
            return redirect(request()->get("redirectBack"));
        }
        elseif (!empty($route)) {
            return redirect(route($route));
        }
        else {
            return redirect()->back();
        }
    }
}


function panelBladeType()
{
    if (Auth::check()) {
        $theme = Auth::user()->theme;
    }
    else {
        $theme = 'detached';
    }
    $result = 'layouts.panel.' . $theme;
    return $result;
}

function shortText($longText, $NumberCharacters = 70)
{
    return !empty($longText) ? mb_substr(strip_tags($longText), 0, $NumberCharacters) . (strlen($longText) > $NumberCharacters ? '...' : '') : '';
}

function MakeUrl($baseRouteName, $array = ['user_id', 'visa_id'])
{
    $parameter = array_merge(["_token" => csrf_token()], request()->only($array));
    $queryString = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    $url = route($baseRouteName);
    return ['parameter' => $parameter, 'queryString' => $queryString, 'url' => $url];
}

function MakeFilterDeleteUrl($Route, $section)
{
    if (request()->route()->getName() == 'applies.show') {
        $url = request()->url() . '?section=' . $section . '&visa_id=' . request()->get('visa_id') . '&user_id=' . request()->get('user_id') . '&apply_id=' . request()->get('apply_id');
    }
    else {
        $url = route($Route . '.index');
    }
    return $url;
}


function MakeObject($array)
{
    return (object)$array;
}


function HandleBooleanForResource($value): ?bool
{
    if($value === null){
        return null;
    }else{
        return (bool)$value;
    }
}


function age($date)
{
    $age = "";
    $carbon = Carbon::parse($date)->diff(\Carbon\Carbon::now());
    if (!empty($carbon->y)) {
        $age .= $carbon->y . ' ' . __("Years") . ' ';
    }
    if (!empty($carbon->m)) {
        $age .= $carbon->m . ' ' . __("Months") . ' ';
    }
    if (!empty($carbon->d)) {
        $age .= $carbon->d . ' ' . __("Days") . ' ';
    }
    return $age;
}
