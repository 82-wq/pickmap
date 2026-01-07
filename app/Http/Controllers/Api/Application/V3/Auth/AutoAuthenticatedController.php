<?php

namespace App\Http\Controllers\Api\Application\V3\Auth;

use App\Constants\UserConstant;
use App\Http\Requests\Api\Application\V3\Apply\ShowRequest;
use App\Http\Requests\Api\Application\V3\Auth\AutoAuthenticatedRequest;
use App\Http\Requests\Api\Application\V3\User\PreRegisterRequest;
use App\Http\Requests\Api\Application\V3\User\RegisterRequest;
use App\Http\Resources\Application\V3\ApplyCollection;
use App\Http\Resources\Application\V3\ApplyResource;
use App\Http\Resources\Application\V3\User\UserSummeryResource;
use App\Models\VerificationCode;
use App\Models\User;
use App\Models\UserLoginToken;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Models\Apply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AutoAuthenticatedController extends BaseController
{


//    public function __construct()
//    {
//        $this->middleware('guest:sanctum');
//    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(AutoAuthenticatedRequest $request)
    {
        $carbon_now = Carbon::now();
        $token = UserLoginToken::query()
            ->where(['token'=>$request->only('at')])
            ->where('expired_at','>',Carbon::now())
            //->where('expired_at','<',Carbon::now()->addMinute())
            ->whereNull('used_at')
            ->first();
        //
        if($token){
            //$token->update(['used_at'=>Carbon::now()]);
            $user = User::where(['id'=>$token->user_id])->first();
            if($user){
                return success_true(
                    [
                        'api_token' => $user->createToken($request->header('User-Agent', 'Other'))->plainTextToken,
                        'lang' => 'fa',
                        'user' => new UserSummeryResource($user)
                    ]
                );
            }
            return success_false(['user'=>['user not found!']]);
        }
        return success_false(['token'=>['token is invalid!']]);
    }


}
