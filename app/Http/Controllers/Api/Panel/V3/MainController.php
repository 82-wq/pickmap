<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\CitySummeryResource;
use App\Http\Resources\Panel\V3\CountrySummeryResource;
use App\Http\Resources\Panel\V3\StateSummeryResource;
use App\Http\Resources\Panel\V3\UserResource;
use App\Models\Apply;
use App\Models\City;
use App\Models\Country;
use App\Models\Invitation;
use App\Models\State;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;


class MainController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $countryIDS = [1,8,14,45,101,103,104];
        $country = Country::query()->select(['name','id'])
            ->orderBy('id','ASC')->get();
        $state = State::query()->select(['name','id','country_id'])
            ->whereIn('country_id',$countryIDS)
            ->orderBy('country_id','ASC')->get();
        $city = City::query()->select(['name','id','state_id','country_id'])
            ->whereIn('country_id',$countryIDS)
            ->orderBy('state_id','ASC')->get();
        $return = [
            'country' => CountrySummeryResource::collection($country),
            'state' => StateSummeryResource::collection($state),
            'city' => CitySummeryResource::collection($city),
        ];
        return success_true($return);
    }

}
