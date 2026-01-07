<?php

namespace App\Http\Controllers\Auth;

use App\Constants\UserConstant;
use App\Constants\VerificationCodeConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\LastActivityLogs;
use App\Models\LastLoginLogs;
use App\Models\VerificationCode;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
//use Torann\GeoIP\Facades\GeoIP;

class AuthenticatedSessionController extends Controller
{


    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param \App\Http\Requests\Auth\LoginRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $auth = User::query()->where(['email' => $request->only('email')])->first();

        if ($auth->status != UserConstant::STATUS_ACTIVE) {
            return $this->destroy($request);
        }
        if (empty($auth->getRoleNames()->toArray()) || in_array('client', $auth->getRoleNames()->toArray())) {
            return $this->destroy($request);
        }

        $auth = User::where('email', $request->only('email'))->value('id');


        $sms_verification = VerificationCode::query()
            ->where(['user_id' => $auth, 'type' => VerificationCodeConstant::TYPE_SMS])
            ->orderBy('id', 'DESC')->first();

        if ($sms_verification && $sms_verification->expired_at > Carbon::now() && $sms_verification->expired_at <= Carbon::now()->addMinutes(2) && $request->get('sms_verification_code') == $sms_verification->code) {

            User::query()->where('id', $auth)->update([
                'last_login' => Carbon::now(),
                'last_activity' => Carbon::now(),
                                                      ]);

            $realIp = $request->header('CF-Connecting-IP');

            if ($realIp) {
                $userIp = $realIp;
            } else {
                $userIp = $request->ip();
            }
//            $location = GeoIP::getLocation($userIp);

            LastLoginLogs::query()->insert([
                                               'user_id' => $auth,
                                               'ip' => $userIp,
                                           ]);

            $request->authenticate();

            $request->session()->regenerate();


            $roles = Auth::user()->getRoleNames();

            if (empty(Auth::user()->getRoleNames()->toArray()) || in_array('client', Auth::user()->getRoleNames()->toArray())) {
                return $this->destroy($request);
            }
            if (!$roles->count() || ($roles->count() == 1 && $roles->first() == 'client')) {
                return $this->destroy($request);
            }
            auth()->logoutOtherDevices($request->get('password'));
            return redirect()->intended(RouteServiceProvider::HOME);
        } else {

            return $this->destroy($request);
        }

    }

    /**
     * Destroy an authenticated session.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
