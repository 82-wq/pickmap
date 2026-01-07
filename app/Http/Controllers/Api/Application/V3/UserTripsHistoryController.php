<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\UserTripHistory\IndexRequest;
use App\Http\Requests\Api\Application\V3\UserTripHistory\ShowRequest;
use App\Http\Requests\Api\Application\V3\UserTripHistory\StoreRequest;
use App\Http\Requests\Api\Application\V3\UserTripHistory\UpdateRequest;
use App\Http\Resources\Application\V3\UserAllHistory;
use App\Http\Resources\Application\V3\UserTripsHistoryResource;
use App\Http\Resources\Application\V3\UserVisaHistoryResource;
use App\Models\TripHistory;
use App\Models\User;
use App\Models\UserVisaHistory;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;


class UserTripsHistoryController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    public function index(IndexRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);
        $history  = $user->tripsHistory->sortByDesc('created_at');
        return UserTripsHistoryResource::collection($history);
    }

    public function show($id,ShowRequest $request) {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);
        $userVisaHistory = TripHistory::query()->with('userMedias')->findOrFail($id);
        return success_true(new UserTripsHistoryResource($userVisaHistory));
    }

    public function store(StoreRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $user_trip_history = TripHistory::create(MagicQuery(TripHistory::columns(), collect($request->validated()), collect([])));
        $user_trip_history->refresh();
        return success_true(new UserTripsHistoryResource($user_trip_history),__('created successfully'));
    }

    public function update($id,UpdateRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $user_trip_history = TripHistory::query()->findOrFail($id);
        $user_trip_history->update(MagicQuery(TripHistory::columns(), collect($request->validated()), collect([$request])));
        $user_trip_history->refresh();
        return success_true(new UserTripsHistoryResource($user_trip_history),__('updated successfully'));
    }

}
