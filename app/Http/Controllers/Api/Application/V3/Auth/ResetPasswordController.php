<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Http\Controllers\Pkg\VisapickHashController;
use App\Http\Requests\Api\Application\V3\Auth\ResetPasswordRequest;
use App\Models\PasswordReset;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends BaseController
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
    public function store(ResetPasswordRequest $request)
    {
//        return $request;
//        if($request->only('password') != $request->only('password_confirmation')){
//            return success_false(["password" => [__("Password not match!")]]);
//        }

        $resetPass = PasswordReset::query()->where(['token' => $request->only('token')])->firstOrFail();
        if($resetPass
           && $resetPass->expired_at > Carbon::now()
           && $resetPass->expired_at <= Carbon::now()->addMinutes(2)){
            $user_id = $resetPass->user_id;
            $user = User::query()->where(['id'=>$user_id])->first();
            if($user){
                $user->update(
                    [
                        'password' => Hash::make($request->get('password'))
                    ]
                );
                return success_true(true,__("Password reset successfully! please login"));
            }
            return success_false(["user" => [__("User not found!")]]);
        }
        return success_false(["token" => [__("Token expired!")]]);

    }


}
