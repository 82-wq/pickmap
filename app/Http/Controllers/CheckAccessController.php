<?php

namespace App\Http\Controllers;


use App\Models\Apply;
use App\Models\BanIp;
use App\Models\Country;
use App\Models\Document;
use App\Models\Form;
use App\Models\Media;
use App\Models\Reservation;
use App\Models\ReservationSession;
use App\Models\Service;
use App\Models\Structure;
use App\Models\User;
use App\Models\UserStructure;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use phpDocumentor\Reflection\Types\Null_;


class CheckAccessController extends Controller
{

    public function saveIP(Request $request)
    {
        $realIp = $request->header('CF-Connecting-IP');

        if ($realIp) {
            $userIp = $realIp;
        } else {
            $userIp = $request->ip();
        }
//        if($userIp)
//            BanIp::query()->insertOrIgnore(['ip'=>$userIp,'expired_at'=>Carbon::now()->addMinute()]);

        return $userIp;
    }
    public function BlockIP(Request $request)
    {
        $realIp = $request->header('CF-Connecting-IP');

        if ($realIp) {
            $userIp = $realIp;
        } else {
            $userIp = $request->ip();
        }
        if($userIp)
            BanIp::query()->insertOrIgnore(['ip'=>$userIp,'expired_at'=>Carbon::now()->addMinute()]);
        return success_true(true);
    }
}
