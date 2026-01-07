<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Models\Bell;
use App\Models\Chat;
use App\Models\Country;
use App\Models\Installment;
use App\Models\Media;
use App\Models\Service;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class MainController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['count']);
    }


    public function main()
    {
        $allService = $this->listService();
        $Service5X = $allService->where('type', '5X');
        $ServiceFileNote = $allService->where('type', 'FileNote');
        $result = [
            'android'         => $this->androidVersion(),
            'visas'           => $this->listVisa(),
            'services'        => $allService,
            'service5X'       => $Service5X,
            'serviceFileNote' => $ServiceFileNote,
            'countries'       => $this->countries(),
        ];
        return success_true($result);
    }

    public function androidVersion()
    {
        $version = 9;
        $forced = TRUE;
        $forced_logout = False;
        $maintenance = TRUE;
        $maintenance_code = 757475;
        $message = "نسخه اپلیکیشن شما قدیمی است. لطفا آن را به روزرسانی نمایید.";
        $url = url('/app/pickmap-old.apk');
        $features = [
            "بروزرسانی بخش چت",
            "بروزرسانی بخش ارتباط با ما",
        ];
        $result = [
            'version'          => $version,
            'forced'           => $forced,
            'url'              => $url,
            'forced_logout'    => $forced_logout,
            'message'          => $message,
            'features'         => $features,
            'maintenance'      => $maintenance,
            'maintenance_code' => $maintenance_code,
        ];
        return $result;
    }

    public function listVisa()
    {
        $visas = Visa::query()->where(['status' => 'active'])->orderBy('id', 'DESC')->get();
        return $visas;
    }

    public function listService()
    {
        $services = Service::query()->orderBy('id', 'DESC')->get();
        return $services;
    }

    public function countries()
    {
        $countries = Country::query()->select('id', 'name')->with([
            'states' => function ($q) {
                $q->select('id', 'country_id', 'name')->orderBy('name');
            },
        ])->orderBy('name')->get();
        return $countries;
    }

}
