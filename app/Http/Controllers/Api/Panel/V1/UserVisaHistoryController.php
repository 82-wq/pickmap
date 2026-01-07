<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\UserVisaHistoryDeleteRequest;
use App\Http\Requests\Api\Panel\V1\UserVisaHistoryIndexRequest;
use App\Http\Requests\Api\Panel\V1\UserVisaHistoryStoreRequest;
use App\Http\Requests\Api\Panel\V1\UserVisaHistoryUpdateRequest;
use App\Http\Resources\Panel\V1\UserVisaHistoryResource;
use App\Models\User;
use App\Models\UserVisaHistory;


class UserVisaHistoryController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy', 'index']);
        $this->middleware(["permission:$this->feature.index"])->only(['index']);
        $this->middleware(["permission:$this->feature.show"])->only(['show']);
        $this->middleware(["permission:$this->feature.create"])->only(['create', 'store']);
        $this->middleware(["permission:$this->feature.edit"])->only(['edit', 'update', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }


    public function index(UserVisaHistoryIndexRequest $request)
    {
        $list = UserVisaHistory::query()->where('user_id', $request->user_id)->with(['userMedias','userMediasArchive'])->get();
        return UserVisaHistoryResource::collection($list);
    }

    public function store(UserVisaHistoryStoreRequest $request)
    {
//        dd($request);
        $user_visa_history = UserVisaHistory::create(MagicQuery(UserVisaHistory::columns(), collect($request->validated()), collect([])));
        $user_visa_history->refresh();
        return new UserVisaHistoryResource($user_visa_history);
    }

    public function update(UserVisaHistoryUpdateRequest $request)
    {
        $user_visa_history = UserVisaHistory::query()->findOrFail($request->id);
        $user_visa_history->update(MagicQuery(UserVisaHistory::columns(), collect($request->validated()), collect([$request])));
        $user_visa_history->refresh();
        return new UserVisaHistoryResource($user_visa_history);
    }

    public function destroy(UserVisaHistoryDeleteRequest $request)
    {
        $user_visa_history = UserVisaHistory::query()->findOrFail($request->id);
        $user_visa_history->delete();
        return success_true(null, __('deleted successfully'));
    }
}
