<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Constants\UserConstant;
use App\Constants\VerificationCodeConstant;
use App\Http\Requests\Api\Application\V3\Apply\ShowRequest;
use App\Http\Requests\Api\Application\V3\User\PreRegisterRequest;
use App\Http\Requests\Api\Application\V3\User\RegisterRequest;
use App\Http\Resources\Application\V3\ApplyCollection;
use App\Http\Resources\Application\V3\ApplyResource;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Models\Apply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class RegisterController extends BaseController
{


    public function __construct()
    {
        $this->middleware('guest:sanctum');
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function register(RegisterRequest $request)
    {


        $user = User::where(['email' => $request->get('email')])->first();
        $sms_verification = VerificationCode::query()
            ->where(['user_id'=>$user->id,'type'=>VerificationCodeConstant::TYPE_SMS])
            ->orderBy('id', 'DESC')->first();

//        if (!Auth::attempt(['email' => $request->get('email'), 'password' => $request->get('password')])) {
//            return success_false(['user' => [__('Credentials not match')]], 'The given data was invalid.', 401);
//        }
        if ($sms_verification && $sms_verification->expired_at > Carbon::now() && $sms_verification->expired_at <= Carbon::now()->addMinutes(2) && $request->get('sms_verification_code') == $sms_verification->code) {
            $user->update(
                [
                    'password' => Hash::make($request->get('password')),
                    'type' => UserConstant::TYPE_USER,
                    'mobile_verified_at' => Carbon::now()->timezone('Asia/Tehran'),
                ]);
            return success_true(
                [
                    'api_token' => $user->createToken($request->header('User-Agent', 'Other'))->plainTextToken,
                    'user' => new UserSummeryResource($user)
                ]
            );
        } else {
            return success_false(['user' => [__("The verification code not valid!")]]);
        }

    }


}
