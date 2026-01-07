<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\UserVisaHistory\IndexRequest;
use App\Http\Requests\Api\Application\V3\UserVisaHistory\ShowRequest;
use App\Http\Requests\Api\Application\V3\UserVisaHistory\StoreRequest;
use App\Http\Requests\Api\Application\V3\UserVisaHistory\UpdateRequest;
use App\Http\Resources\Application\V3\UserAllHistory;
use App\Http\Resources\Application\V3\UserVisaHistoryResource;
use App\Models\User;
use App\Models\UserVisaHistory;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;


class UserVisaHistoryController extends BaseController
{


    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    public function index(IndexRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);
        $history  = $user->visaHistories;

        // with below syntax you can inject other relation User::class to response flow
        $history = $this->mergeVisaHistories($history,$user->tripsHistory);
        $history = $this->mergeVisaHistories($history,$user->citizenship);
        $history = $this->mergeVisaHistories($history,$user->assessments);


        $history = $history->sortByDesc('created_at');
        return  UserAllHistory::collection($history);
    }

    public function show(ShowRequest $request) {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $userVisaHistory = UserVisaHistory::query()->with('userMedias')->findOrFail($request->id);
        return success_true(new UserVisaHistoryResource($userVisaHistory));
    }

    public function store(StoreRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $user_visa_history = UserVisaHistory::create(MagicQuery(UserVisaHistory::columns(), collect($request->validated()), collect([])));
        $user_visa_history->refresh();
        return success_true(new UserVisaHistoryResource($user_visa_history),__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        $user = User::where('id', Auth::Id())->first();
        $user = $user->getUserOrUserFamilyByRequest($request);

        $user_visa_history = UserVisaHistory::query()->findOrFail($request->id);
        $user_visa_history->update(MagicQuery(UserVisaHistory::columns(), collect($request->validated()), collect([$request])));
        $user_visa_history->refresh();
        return success_true(new UserVisaHistoryResource($user_visa_history),__('updated successfully'));
    }

    // inject $newData relation collection to $alreadyHistory collection
    public function mergeVisaHistories(Collection $alreadyHistory,$newData)
    {
        if ($newData->count() == 0)
            return $alreadyHistory;

        return $alreadyHistory->merge($newData);
    }
}
