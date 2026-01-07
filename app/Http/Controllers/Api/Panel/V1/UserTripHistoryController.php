<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\TripHistory\UserTripHistoryDeleteRequest;
use App\Http\Requests\Api\Panel\V1\TripHistory\UserTripHistoryIndexRequest;
use App\Http\Requests\Api\Panel\V1\TripHistory\UserTripHistoryStoreRequest;
use App\Http\Requests\Api\Panel\V1\TripHistory\UserTripHistoryUpdateRequest;
use App\Http\Resources\Application\V3\UserTripsHistoryResource;
use App\Http\Resources\Panel\V1\UserVisaHistoryResource;
use App\Models\TripHistory;
use App\Models\User;
use App\Models\UserVisaHistory;


class UserTripHistoryController extends Controller
{

    protected $feature = 'trips_history';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy', 'index']);
        $this->middleware(["permission:$this->feature.index"])->only(['index']);
        $this->middleware(["permission:$this->feature.show"])->only(['show']);
        $this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
        $this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }


    public function index(UserTripHistoryIndexRequest $request)
    {
        $list = TripHistory::query()->where('user_id', $request->user_id)->with(['userMedias','userMediasArchive'])->get();
        return UserTripsHistoryResource::collection($list);
    }

    public function store(UserTripHistoryStoreRequest $request)
    {
        $trip_history = TripHistory::create(MagicQuery(TripHistory::columns(), collect($request->validated()), collect([])));
        $trip_history->refresh();
        return new UserTripsHistoryResource($trip_history);
    }

    public function update(UserTripHistoryUpdateRequest $request)
    {
        $trip_history = TripHistory::query()->findOrFail($request->id);
        $trip_history->update(MagicQuery(TripHistory::columns(), collect($request->validated()), collect([$request])));
        $trip_history->refresh();
        return new UserTripsHistoryResource($trip_history);
    }

    public function destroy(UserTripHistoryDeleteRequest $request)
    {
        $trip_history = TripHistory::query()->findOrFail($request->id);
        $trip_history->delete();
        return success_true(null, __('deleted successfully'));
    }
}
