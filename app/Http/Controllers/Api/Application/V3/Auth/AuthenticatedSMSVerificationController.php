<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FarazSMS;
use App\Http\Controllers\Pkg\SmsKavenegarController;
use App\Http\Controllers\VisaPickMailSender;
use App\Http\Requests\Api\Application\V3\Auth\AuthenticatedSMSVerificationStoreRequest;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;

class AuthenticatedSMSVerificationController extends Controller
{

    /**
     * @param AuthenticatedSMSVerificationStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(AuthenticatedSMSVerificationStoreRequest $request)
    {
        //check user mobile number
        $auth = User::query()->where(['mobile' => $request->only('mobile'),'email' => $request->only('email')])->first();
        if ($auth && $auth->mobile) {
            $rand = rand(111111, 999999);

            //check Verification code
            $check = VerificationCode::query()
                ->where(['user_id' => $auth->id])
                ->whereBetween('expired_at', [Carbon::now(), Carbon::now()->addMinutes(2)])
                ->first();
            $mobile = generateMobileNumber($auth->country_code,$auth->mobile);
            if (!$check) {

                $save = new VerificationCode();
                $save->user_id = $auth->id;
                $save->code = $rand;
                $save->expired_at = Carbon::now()->addMinutes(2);
                $save->save();

                if (!empty($auth->email)) {
                    $email = new VisaPickMailSender;
                    $email->SendByEmailAddresses(
                        [$auth->email],
                        'auth_login',
                        ['code' => $rand]);
                }

                if($auth->country_code == '+98'){
                    $FarazSMS = new FarazSMS;
                    $FarazSMS->SendByPattern(
                        [$auth->mobile],
                        'LoginSendVerificationCode',
                        ['verification-code' => $rand]
                    );
                }else{
                    $result = SmsKavenegarController::sendOtp($mobile,  $rand, 'SendVerificationCodePickmap');
                    if($result == 200){
                        return success_true(true,__("Code send successfully"));
                    }else if ($result == 411){
                        return success_false(["code"=>[__("Shipping restrictions in the desired country!")]]);
                    }else{
                        return success_false(["code"=>[__("Can`t send verification code!")]]);
                    }
                }


                return success_true(true,__("Code send successfully"));
            }
            return success_false(["code"=>[__("Code send before")]]);
        }
        return success_false(["user"=>[__("user not found!")]]);
    }
}

