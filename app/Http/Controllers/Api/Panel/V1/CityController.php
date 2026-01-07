<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Requests\Api\Panel\V1\CityIndexRequest;
use App\Http\Resources\Panel\V1\CityResource;
use App\Http\Resources\Panel\V1\StateResource;
use App\Models\City;
use App\Models\State;
use Illuminate\Routing\Controller as BaseController;

class CityController extends BaseController
{

    public function index(CityIndexRequest $request)
    {
        return CityResource::collection(City::query()->where('state_id', $request->state_id)
            ->select('id','name')
            ->orderBy('name')->get());
    }

}
