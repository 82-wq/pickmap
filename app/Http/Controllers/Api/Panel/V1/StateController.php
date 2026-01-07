<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Requests\Api\Panel\V1\StateIndexRequest;
use App\Http\Resources\Panel\V1\StateResource;
use App\Models\State;
use Illuminate\Routing\Controller as BaseController;

class StateController extends BaseController
{

    public function index(StateIndexRequest $request)
    {
        return StateResource::collection(State::query()->where('country_id', $request->country_id)
            ->select('id','name')
            ->orderBy('name')->get());
    }

}
