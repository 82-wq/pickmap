<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleSocialiteController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleCallback()
    {
        try {

            $user = Socialite::driver('google')->user();
            $avatar = str::random(60);
            $patch = '/uploads/avatar/' . $avatar . '.jpg';
            Storage::disk('root')->put($patch, file_get_contents($user->avatar));
            //            dd(['user' => $user, 'url' => $patch]);
            $findUser = User::query()->where('social_id', $user->id)->first();

            if ($findUser) {

                Auth::login($findUser);

                return redirect('/dashboard');

            }
            else {
                $newUser = User::query()->create([
                    'first_name'  => $user->user["given_name"],
                    'last_name'   => $user->user["family_name"],
                    'avatar'      => $avatar,
                    'email'       => $user->email,
                    'social_id'   => $user->id,
                    'social_type' => 'google',
                    'password'    => Hash::make(str::random(10))
                ]);

                Auth::login($newUser);

                return redirect('/dashboard');
            }

        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }
}
