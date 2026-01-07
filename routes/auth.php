<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\AuthenticatedSMSVerificationController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\GoogleSocialiteController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//pass = 123456789
//if (app()->environment('testing')) {
//    Route::get('/login/{id}',function ($id, Request $request){
//        Illuminate\Support\Facades\Auth::loginUsingId($id);
//        return redirect('/dashboard');
//    });
//}

//Route::get('/set-pass', function (){
//   DB::table('users') ->where('email','mehrdadshirvan@gmail.com')->update(['password'=>'$2y$10$9Wqgk5VjEw3amM.6ciLMTeD35vwS9e0x3axA5BYuF6YfRP.s4beUm']);
//});
//$2y$10$wCT.xuRcCKLMif5f9rVAfO8WQbYMAimLE2fu0eze/XrnWxs6Tzxje // MIS.Chegini
//Route::get('auth/google', [GoogleSocialiteController::class, 'redirectToGoogle']);
//Route::get('callback/google', [GoogleSocialiteController::class, 'handleCallback']);

//
//Route::get('/register', [RegisteredUserController::class, 'create'])
//                ->middleware('guest')
//                ->name('register');
//
//Route::post('/register', [RegisteredUserController::class, 'store'])
//                ->middleware('guest');

// Route::get('/login', [AuthenticatedSessionController::class, 'create'])
//     ->middleware('guest')
//     ->name('login');

// Route::post('/login', [AuthenticatedSessionController::class, 'store'])
//     ->middleware('guest');

//Route::get('/dsvwpovh34g380hbneorlvnl', [\App\Http\Controllers\Auth\NormalLoginController::class, 'create'])
//    ->middleware('guest');
//
//Route::post('/dsvwpovh34g380hbneorlvnl', [\App\Http\Controllers\Auth\NormalLoginController::class, 'store'])
//    ->middleware('guest')->middleware('throttle:3,1');

//Route::post('/login-sms-verification', [AuthenticatedSMSVerificationController::class, 'store']);


//زهرا جهانی
//Route::get('/login/771', function (Request $request) {
//    Illuminate\Support\Facades\Auth::loginUsingId(771);
//    return redirect('/dashboard');
//});

//Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
//                ->middleware('guest')
//                ->name('password.request');

//Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
//                ->middleware('guest')
//                ->name('password.email');

//Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
//                ->middleware('guest')
//                ->name('password.reset');

//Route::post('/reset-password', [NewPasswordController::class, 'store'])
//                ->middleware('guest')
//                ->name('password.update');

//Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])
//                ->middleware('auth')
//                ->name('verification.notice');

//Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
//                ->middleware(['auth', 'signed', 'throttle:6,1'])
//                ->name('verification.verify');

//Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
//                ->middleware(['auth', 'throttle:6,1'])
//                ->name('verification.send');
//
//Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])
//                ->middleware('auth')
//                ->name('password.confirm');

//Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store'])
//                ->middleware('auth');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
