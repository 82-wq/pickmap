<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Constants\UserConstant;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Requests\Api\Application\V3\User\PreRegisterRequest;
use App\Http\Requests\Api\Application\V3\User\RegisterRequest;
use App\Http\Requests\Api\Application\V3\User\UpdateRequest;
use App\Http\Requests\Api\Application\V3\User\UserAvatarRequest;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Http\Resources\Application\V3\UserCompleteResource;
use App\Http\Resources\Application\V3\UserWithApplyAndFamilyResource;
use App\Models\Address;
use App\Models\Apply;
use App\Models\Bell;
use App\Models\Chat;
use App\Models\Installment;
use App\Models\Note;
use App\Models\VerificationCode;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\UserStructure;
use Carbon\Carbon;
use DB;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['info', 'update', 'logout', 'badge','badgeV2', 'family', 'notify', 'setResidenceStatus', 'getResidenceStatus', 'familyList']);
    }

    public function getResidenceStatus()
    {
        return auth()->check()
            ? Response()->json(['residence_status' => auth()->user()->residence_status])
            : Response()->json(['messgae' => 'auth error'], 401);
    }

    public function setResidenceStatus(Request $req)
    {
        $req->validate([
            'residence_status' => 'required|in:offshore,onshore',
        ]);

        $user = auth()->user();
        $result = $user->update(['residence_status' => $req->residence_status]);
        return $result
            ? Response()->json(['messgae' => __('updated successfully')])
            : Response()->json(['messgae' => __('Information could not be saved')]);
    }


    /**
     * @OA\Post(
     *     path="/api/v3/user/login",
     *     security={ {"sanctum": {} }},
     *     tags={"user","all"} ,
     *     summary="لاگین کاربر و در یافت توکن ورود",
     *     @OA\Parameter(
     *      name="email",
     *      example="mohammad@gmail.com",
     *      in="query",
     *      required=true,
     *      @OA\Schema(type="string"),
     *       ),
     *     @OA\Parameter(
     *      name="password",
     *      example="12345678",
     *      in="query",
     *      required=true,
     *      @OA\Schema(type="string"),
     *       ),
     *     @OA\Response(
     *         response=200,
     *         description="دریافت توکن"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="اطلاعات ورود اشتباه است"
     *     )
     * )
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function login(Request $request)
    {
        $attr = $request->validate([
            'email' => 'required|string|email|max:75',
            'password' => 'required|string|min:6|max:50'
        ]);

        $user = User::query()->where(['email' => $request->only('email'), 'type' => UserConstant::TYPE_PRE_REGISTER])->first();
        if ($user && empty($user->mobile_verified_at)) {
            return success_false(['mobile' => [__("Please register")]]);
        }
        //        $request->lang
        if (!Auth::attempt($attr)) {
            return success_false(['user' => [__('Credentials not match')]], 'The given data was invalid.', 401);
        } else {
            User::where('id', Auth::id())->update(['lang' => 'fa']);
            if (Auth::user()->status != UserConstant::STATUS_ACTIVE) {
                return success_false(['error' => [__("Your account is not active!")]]);
            }

            return success_true([
                'api_token' => auth()->user()->createToken($request->header('User-Agent', 'Other'))->plainTextToken,
                'lang' => 'fa',
                'user' => new UserSummeryResource(auth()->user())
            ]);
        }
    }


    /**
     * @OA\Post(
     *     path="/api/v3/user/logout",
     *     security={ {"sanctum": {} }},
     *     tags={"user","all"} ,
     *     summary="logout user",
     *     @OA\Response(
     *         response=200,
     *         description="logged out is successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *     )
     * )
     * @return JsonResponse
     */
    public function logout()
    {
        $user = request()->user();
        auth()->user()->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        return success_true(null, 'Tokens Revoked');
    }

    /**
     * @OA\Get(
     *     path="/api/v3/user/info",
     *     security={ {"sanctum": {} }},
     *     summary="نمایش جزئیات کاربر",
     *     description="show all user details",
     *     tags={"user","all"},
     *     @OA\Parameter(
     *       name="user_id",
     *       description="آیدی خود کاربر یا یکی از اعضای خانوادش",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="show user details",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     ) ,
     * )
     */
    public function info(Request $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);
        return new UserCompleteResource($user);
    }

    /**
     * @OA\Post(
     *     path="/api/v3/user/update",
     *     security={ {"sanctum": {} }},
     *     description="
     *     All values ​​of type old_passport are forced if old_passport_is_active is equal to 1
     *     ",
     *     tags={"user","all"} ,
     *     summary="بروز رسانی اطلاعات کاربر",
     *     @OA\Parameter(
     *       name="user_id",
     *       description="آیدی خود کاربر یا یکی از اعضای خانوادش",
     *       example=2,
     *       in="query",
     *       required=true,
     *       @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *       name="first_name",
     *       example="محمد",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     *      @OA\Parameter(
     *       name="last_name",
     *       example="زرآبادی",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="en_first_name",
     *       example="mohammad",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="en_last_name",
     *       example="zarabadi",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="national_code",
     *       example="0018863493",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="passport_number",
     *       example="5648989",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="country_code",
     *       example="0098",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="mobile",
     *       example="9100433256",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="is_married",
     *       example="yes",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="partner_name",
     *       example="مریم حسینی",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="en_partner_name",
     *       example="maryam hosseini",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="children_number",
     *       example="2",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="children_names",
     *       example="علی و حسن",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_is_active",
     *       example="1",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_country_id",
     *       example="30",
     *       description="if old_passport_is_active == 1 than required this parameter",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_created_at",
     *       example="2022-02-03",
     *       description="if old_passport_is_active == 1 than required this parameter",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_expired_at",
     *       example="2022-02-06",
     *       description="if old_passport_is_active == 1 than required this parameter",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_number",
     *       example="54546",
     *       description="if old_passport_is_active == 1 than required this parameter",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_first_name",
     *       example="alireza",
     *       description="if old_passport_is_active == 1 than required this parameter",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     * @OA\Parameter(
     *       name="old_passport_last_name",
     *       example="salehi",
     *       description="if old_passport_is_active == 1 than required this parameter",
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="update is successfully",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     )
     * )
     * @param UpdateRequest $request
     *
     * @return JsonResponse
     */
    public function update(UpdateRequest $updateRequest)
    {
        $user = auth()->user();
        $user = $user->getUserOrUserFamilyByRequest($updateRequest);
        if (!empty($updateRequest->notification_token)) {
            DB::table('personal_access_tokens')->where(['notification_token' => $updateRequest->notification_token])->update(['notification_token' => Null]);
            auth()->user()->tokens()->where('id', auth()->user()->currentAccessToken()->id)->update(['notification_token' => $updateRequest->notification_token]);
        } else {
            $data = MagicQuery(User::clientUpdateColumns, $updateRequest, collect($user));
            foreach ($data as $key => $value) {
                $user[$key] = $value;
            }
            $changes = $user->getDirty();
            $system_note = $this->createSystemNote($changes, $user->system_note);
            $user->system_note = $system_note;
            $user->auth_status = 'pending';
            $user->save();
        }
        return success_true(new UserCompleteResource($user), 'اطلاعات شما با موفقیت ذخیره شد');
    }

    public function updateAvatar(UserAvatarRequest $request)
    {
        if ($request->has('user_id')) {
            $user_id = $request->get('user_id');
        } else {
            $user_id = auth()->user();
        }
        //return $user_id;
        if ($request->has('avatar')) {
            $file = $request->file('avatar');
            $upload = UploadFileController::upload($file);
            $user = User::query()->where(['id' => $request->get('user_id')])->first();
            $user->update(['avatar' => $upload ? $upload['url'] : null]);
        }
        return success_true('avatar updated successfully!');
    }

    private function createSystemNote(array $changes, $system_note = [])
    {
        foreach ($changes as $key => $value) {
            $exists = false;
            if (!empty($system_note)) {
                foreach ($system_note as $item) {
                    if ($item['key'] == $key) {
                        $exists = true;
                        $item['value'] = __('validation.attributes.' . $key);
                        break;
                    }
                }
            }

            if (!$exists) {
                $system_note[] = [
                    'key' => $key,
                    'value' => __('validation.attributes.' . $key)
                ];
            }

        }
        return $system_note;
    }

    /**
     * @OA\Get(
     *     path="/api/v3/user/badge",
     *     security={ {"sanctum": {} }},
     *     summary="show count new_bell,new_chat,address,notes,apply",
     *     description="in detfault request return count badge for all apply_id",
     *     tags={"user","all"},
     *     @OA\Parameter(
     *       name="apply_id",
     *       description="این  پارامتر زمانی که بخواهیم تعداد آیتم های یک پروند را بگیریم اجباری است",
     *       example=2,
     *       in="query",
     *       @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="show badges",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     ) ,
     * )
     */
    public function badge()
    {
        $bell = Bell::query()->where([
            'user_id' => Auth::id(),
            'is_read' => 0
        ])->where('show_date', '<=', Carbon::now())->whereHas('apply', function ($query) {
            $query->where('status', 'open');
        })->count();

        $chat = Chat::where(['user_id' => Auth::id(), 'is_support' => 1, 'is_read' => 0])->count();

        $address = Address::where(['user_id' => Auth::id(), 'status' => 'notAccepted'])->count();

        $mission = UserStructure::where(['user_id' => Auth::id(), 'status' => 'notAccepted'])->whereHas('apply', function ($query) {
            $query->where('status', 'open');
        })->count();

        $installment = Installment::where(['user_id' => Auth::id()])->whereHas('apply', function ($query) {
            $query->where('status', 'open');
        })->whereIn('status', [
            'AskingForPayment',
            'DifficultyPaying'
        ])->count();

        $notes = Note::where([['user_id', Auth::id()], ['is_seen', 0]]);
        // GET NOTES BY 'apply_id'
        if (request()->apply_id && request()->apply_id != 'undefined')
            $notes = $notes->where('apply_id', request()->apply_id);
        $notes = $notes->count();

        $ticketlist = Ticket::query()->where(['user_id' => Auth::id()])
            ->whereNull('deleted_at')
            ->whereIn('status', ['answered'])
            ->pluck('id')->toArray();
        if (!empty($ticketlist)) {
            $ticketCount = TicketMessage::query()
                ->whereNull('deleted_at')
                ->where(['role' => 'support', 'is_read' => 0])
                ->whereIn('ticket_id', $ticketlist)
                ->count();
        } else {
            $ticketCount = 0;
        }

        $result = [
            'new_bell' => $bell,
            'new_chat' => $chat,
            'address' => $address,
            'notes' => $notes,
            'ticket' => $ticketCount,
            'apply' => ($address + $mission + $installment),
        ];
        return success_true($result, 'نتایج بدست امده');
    }


    private function BadgeController()
    {

    }

    /**
     * @OA\Get(
     *     path="/api/v3/user/family",
     *     security={ {"sanctum": {} }},
     *     summary="مشاهده اعضای خانواده | View family members",
     *     tags={"user","all"},
     *     @OA\Response(
     *         response=200,
     *         description="List of family members",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     ) ,
     * )
     */
    public function family()
    {
        $user = User::with([
            'father',
            'mother',
            'partner'
        ])->findOrFail(Auth::Id());
        $user->children;
        return new UserWithApplyAndFamilyResource($user);
    }


    public function familyList()
    {
        $user = User::with([
            'father',
            'mother',
            'partner',
            'dependents'
        ])->findOrFail(Auth::Id());

        $Arr = [];
        $userMain = [
            'id' => $user->id,
            'first_name' => $user->first_name,
            'en_first_name' => $user->en_first_name,
            'last_name' => $user->last_name,
            'en_last_name' => $user->en_last_name,
            'full_name' => $user->full_name,
            'avatar_url' => $user->avatar_url,
            'type' => 'main_applicant',
            'type_translation' => __("Main applicant"),
        ];

        array_push($Arr, $userMain);

        if (!empty($user->partner)) {
            $partner = [
                'id' => $user->partner->id,
                'first_name' => $user->partner->first_name,
                'en_first_name' => $user->partner->en_first_name,
                'last_name' => $user->partner->last_name,
                'en_last_name' => $user->partner->en_last_name,
                'full_name' => $user->partner->full_name,
                'avatar_url' => $user->partner->avatar_url,
                'type' => 'partner',
                'type_translation' => __("partner"),
            ];
            array_push($Arr, $partner);
        }
        if (!empty($user->children)) {
            foreach ($user->children as $child) {
                $childArr = [
                    'id' => $child->id,
                    'first_name' => $child->first_name,
                    'en_first_name' => $child->en_first_name,
                    'last_name' => $child->last_name,
                    'en_last_name' => $child->en_last_name,
                    'avatar_url' => $child->avatar_url,
                    'full_name' => $child->full_name,
                    'type' => 'child',
                    'type_translation' => __("Children"),
                ];
                array_push($Arr, $childArr);
            }
        }

        if (!empty($user->dependents)) {
            foreach ($user->dependents as $dependent) {
                $dependentNew = [
                    'id' => $dependent->id,
                    'first_name' => $dependent->first_name,
                    'en_first_name' => $dependent->en_first_name,
                    'last_name' => $dependent->last_name,
                    'en_last_name' => $dependent->en_last_name,
                    'full_name' => $dependent->full_name,
                    'avatar_url' => null,
                    'type' => 'dependent',
                    'type_translation' => __($dependent->relative),
                ];
                array_push($Arr, $dependentNew);
            }
        }


        return success_true($Arr);
    }

    /**
     * @OA\Get(
     *     path="/api/v3/user/notify",
     *     security={ {"sanctum": {} }},
     *     summary="get list of all notify | لیست اقساط",
     *     tags={"user","all"},
     *     @OA\Response(
     *         response=200,
     *         description="list notify",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید",
     *         @OA\JsonContent()
     *     ) ,
     * )
     */
    public function notify()
    {
        $installment = Installment::where(['user_id' => Auth::id()])->whereHas('apply', function ($query) {
            $query->where('status', 'open');
        })->whereIn('status', [
            'AskingForPayment',
            'DifficultyPaying'
        ])->get()->groupBy('apply_id');

        $result = [];
        foreach ($installment as $apply_id => $value) {
            $apply = Apply::where(['id' => $apply_id, 'user_id' => Auth::id()])->with("visa")->first();
            $title = "اطلاعیه پرداخت اقساط";
            $description = "کاربر گرامی در پرونده " . $apply->visa->name . " تعداد " . $value->count() . " قسط شما در انتظار پرداخت می‌باشد ";
            $result[] = ["title" => $title, "description" => $description];
        }
        return success_true($result);
    }

}
