<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Constants\VerificationCodeConstant;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Requests\Api\Application\V3\Auth\EmailVerificationRequest;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;


class VerifyEmailController extends BaseController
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
    public function store(EmailVerificationRequest $request)
    {
        $user = User::query()->where(['email' => $request->only('email')])->firstOrFail();

        if ($user && !empty($user->email)) {
            $check = VerificationCode::query()
                ->where(['user_id' => $user->id,'type'=>VerificationCodeConstant::TYPE_Email])
                ->whereBetween('expired_at', [Carbon::now(), Carbon::now()->addMinutes(2)])
                ->first();
            if (!$check) {
                $rand = rand(111111, 999999);

                VerificationCode::insertGetId(
                    [
                        'user_id' => $user->id,
                        'code' => $rand,
                        'expired_at' => Carbon::now()->addMinutes(2),
                        'type' => VerificationCodeConstant::TYPE_Email
                    ]
                );

                $email = new VisaPickMailSender;
                $email->SendByEmailAddresses([$user->email], 'auth_forget_password', ['code' => $rand]);

                return success_true(true,__("Code send successfully"));
            } else {
                return success_false(["code" => [__("Code send before")]]);
            }
        }
        return success_false(["user" => [__("user not found!")]]);

    }


}
