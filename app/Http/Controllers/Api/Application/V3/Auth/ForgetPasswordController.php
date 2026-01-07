<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Constants\VerificationCodeConstant;
use App\Http\Controllers\Pkg\VisapickHashController;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Requests\Api\Application\V3\Auth\EmailVerificationRequest;
use App\Http\Requests\Api\Application\V3\Auth\ForgetPasswordRequest;
use App\Models\PasswordReset;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;


class ForgetPasswordController extends BaseController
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
    public function store(ForgetPasswordRequest $request)
    {
        $user = User::query()->where(['email' => $request->only('email')])->firstOrFail();
        $verification = VerificationCode::query()
            ->where(['user_id'=>$user->id,'type'=>VerificationCodeConstant::TYPE_Email])
            ->orderBy('id', 'DESC')->first();

        if ($user && $verification) {
            if ($verification->expired_at > Carbon::now()
                && $verification->expired_at <= Carbon::now()->addMinutes(5)
                && $request->get('code') == $verification->code) {


                //check get token before?

                $check = PasswordReset::query()
                    ->where(['user_id'=>$user->id])
                    ->where('expired_at' ,'>',Carbon::now())
                    ->where('expired_at' ,'<',Carbon::now()->addMinutes(2))
                    ->first();
                if(!$check){
                    $email = $user->email;
                    $code = $verification->code;
                    $token = VisapickHashController::generateAuthHash($user->id);

                    PasswordReset::insert(
                        [
                            'user_id' => $user->id,
                            'email' => $email,
                            'token' => $token,
                            'expired_at' => Carbon::now()->addMinutes(2),
                        ]
                    );
                    return success_true(['token' => $token]);
                }else{
                    return success_true(['token' => $check->token]);
                }
            }
            return success_false(["code" => [__("Code is invalid!")]]);
        }
        return success_false(["data" => [__("Data is invalid!")]]);
    }


}
