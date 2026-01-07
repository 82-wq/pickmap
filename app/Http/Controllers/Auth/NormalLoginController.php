<?php

namespace App\Http\Controllers\Auth;

use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Models\LastLoginLogs;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NormalLoginController extends Controller
{
    public function create()
    {
        return view('auth.normal_login');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|email|string|min:8|max:255|exists:users,email',
                'password' => 'required|string|min:8|max:191',
            ]
        );

        if (Str::contains(strtolower($request->userAgent()), ['bot', 'crawler', 'scraper'])) {
            return abort(403);
        }

        $auth = User::query()->where(['email' => $request->only('email')])->first();

        // بررسی رمز عبور
        if (!Hash::check($request->input('password'), $auth->password)) {

            usleep(500000); // 0.5 ثانیه
            return back()->withErrors(['password' => 'رمز عبور اشتباه است.']);
        }


        if ($auth->status != UserConstant::STATUS_ACTIVE) {
            return $this->destroy($request);
        }
        if (empty($auth->getRoleNames()->toArray()) || in_array('client', $auth->getRoleNames()->toArray())) {
            return $this->destroy($request);
        }


        $auth->update([
            'last_login' => Carbon::now(),
            'last_activity' => Carbon::now(),
        ]);

        $realIp = $request->header('CF-Connecting-IP');

        if ($realIp) {
            $userIp = $realIp;
        } else {
            $userIp = $request->ip();
        }

        LastLoginLogs::query()->insert([
            'user_id' => $auth->id,
            'ip' => $userIp,
        ]);


        Auth::login($auth);

        // 8. محافظت از session hijacking
        $request->session()->regenerate();


        return redirect()->intended('/dashboard');
    }


    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return abort(403, 'دسترسی غیرمجاز.');
    }
}
