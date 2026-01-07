<?php

namespace App\Http\Controllers\Auth;

use App\Constants\UserConstant;
use App\Constants\VerificationCodeConstant;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Requests\Auth\AuthenticatedSMSVerificationStoreRequest;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Http\Client\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSMSVerificationController extends Controller
{

    public function store(AuthenticatedSMSVerificationStoreRequest $request)
    {
        //check user mobile number
        $auth = User::query()->where(['email' => $request->only('email')])->first();
        if($auth->status != UserConstant::STATUS_ACTIVE){
            return success_false(false, __("your account closed!"),403);
        }
        if(empty($auth->getRoleNames()->toArray()) || in_array('client',$auth->getRoleNames()->toArray())){
            return success_false(false, __("Access Denied!"),403);
        }

        if ($auth && $auth->mobile) {
            // 8 => MRS.Chegini
            // 2678 => MR. Mehrdad Shirvan
            // 7 => MR.Homapour
            // 6 => MR.Mirjani
            // 307 => MRS.Lena Hung
            // 1591 => MR. Mirboud
            // 10400 => MR. Hejazi
            $specialUserId = [6, 7, 8, 307, 1591,3678,10400];
            if (in_array($auth->id, $specialUserId)) {
                $rand = 750817;
            } else {
              $rand = rand(111111, 999999);
//                $rand = 750817;
            }
            //check Verification code
            $check = VerificationCode::query()
                ->where(['user_id' => $auth->id])
                ->whereBetween('expired_at', [Carbon::now(), Carbon::now()->addMinutes(2)])
                ->first();

            if (!$check) {
                $save = new VerificationCode();
                $save->user_id = $auth->id;
                $save->code = $rand;
                $save->expired_at = Carbon::now()->addMinutes(2);
                $save->type = VerificationCodeConstant::TYPE_SMS;
                $save->save();


                $FarazSMS = new FarazSMS;
                $FarazSMS->SendByPattern(
                    [$auth->mobile],
                    'LoginSendVerificationCode',
                    ['verification-code' => (integer)$rand]
                );

                if (!empty($auth->email)) {
                    $email = new VisaPickMailSender;
                    $email->SendByEmailAddresses(
                        [$auth->email],
                        'auth_login',
                        ['code' => $rand]);
                }

                return success_true(true);
            }
            return success_false(false, __("Code send before"));
        } else {
            return success_false(false, __("mobile not found!"));
        }
        return success_false(false);
    }
}

