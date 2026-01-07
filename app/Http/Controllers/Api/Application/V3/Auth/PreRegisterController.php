<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Constants\UserConstant;
use App\Http\Requests\Api\Application\V3\Apply\ShowRequest;
use App\Http\Requests\Api\Application\V3\User\PreRegisterRequest;
use App\Http\Resources\Application\V3\ApplyCollection;
use App\Http\Resources\Application\V3\ApplyResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Models\Apply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class PreRegisterController extends BaseController
{

    public function __construct()
    {
        $this->middleware('guest:sanctum');
    }

    /**
     * @param PreRegisterRequest $request
     *
     * @return JsonResponse
     */
    public function preRegister(PreRegisterRequest $request)
    {
        $checkUser = User::where(['mobile' => $request->get('mobile')])
            ->orWhere(['email' => $request->get('email')])
            ->first();
        if($checkUser && $checkUser->type == UserConstant::TYPE_PRE_REGISTER){
            return success_true(true,__("You have already registered! You should verified mobile number!"));
        }else if ($checkUser && empty($checkUser->mobile_verified_at)){
            return success_true(true,__("You have already registered! You should verified mobile number!"));
        }
        else if($checkUser && $checkUser->mobile == $request->get('mobile')){
            return success_false(["mobile"=>[__('You have already registered! Please login')]],__('You have already registered! Please login'));
        }
        else if($checkUser && $checkUser->email == $request->get('email')) {
            return success_false(["email"=>[__("You have already registered! Please login")]],__('You have already registered! Please login'));
        }elseif($checkUser && !empty($checkUser->mobile_verified_at)){
            return success_false(["user"=>[__("You have already registered! Please login")]],__('You have already registered! Please login'));
        }elseif (!$checkUser){
            User::insertGetId(
                [
                    'first_name' => $request->get('first_name'),
                    'last_name' => $request->get('last_name'),
                    'mobile' => $request->get('mobile'),
                    'email' => $request->get('email'),
                    'country_code' => $request->get('country_code'),
                    'password' => Hash::make($request->get('password')),
                    'type' => UserConstant::TYPE_PRE_REGISTER,
                    'register_from' => UserConstant::RegisterFromApplication,
                ]
            );

            return success_true(true, __("Your registration was successful"));
        }
    }


}
