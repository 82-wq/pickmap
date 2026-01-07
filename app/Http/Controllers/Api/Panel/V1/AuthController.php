<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Requests\Api\Operator\V1\User\UpdateRequest;
use App\Http\Resources\Panel\V1\UserResource;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['info', 'update', 'logout']);
        $this->middleware('ChangeAllFormat');
    }


    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function register(Request $request)
    {
        $attr = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6'
        ]);

        $user = User::query()->create([
            'name'     => $attr['name'],
            'password' => Hash::make($request->password),
            'email'    => $attr['email']
        ]);
        return success_true([
            'api_token' => $user->createToken($request->header('User-Agent', 'Other'))->plainTextToken
        ]);
    }


    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function login(Request $request)
    {
        $attr = $request->validate([
            'email'    => 'required|string|email|exists:users,email',
            'password' => 'required|string|min:6'
        ]);

        if (!Auth::attempt($attr)) {
            return success_false(['user' => ['Credentials not match']], 'The given data was invalid.', 401);
        }
        else {

            return success_true([
                'api_token' => auth()->user()->createToken($request->header('User-Agent', 'Other'))->plainTextToken
            ]);
        }
    }


    /**
     * @return JsonResponse
     */
    public function logout()
    {
        $user = request()->user();
        auth()->user()->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        return success_true(null, 'Tokens Revoked');
    }


    /**
     * @return UserResource|JsonResponse
     */
    public function info()
    {
        if (auth()->user()->tokenCan('profile')) {
            $user = User::where('id', Auth::Id())->with([])->first();
            return new UserResource($user);
        }
        else {
            return access_denied();
        }
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function update(Request $request)
    {
        $user = User::where('id', Auth::id())->first();
        $user->update(MagicQuery([
            'avatar',
            'first_name',
            'last_name',
            'en_first_name',
            'en_last_name',
        ], $request, collect($user)));
        return success_true(NULL, 'اطلاعات شما با موفقیت ذخیره شد');
    }


}
