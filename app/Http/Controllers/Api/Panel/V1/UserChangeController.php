<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\UserChangeConstant;
use App\Http\Requests\Api\Panel\V1\UserChangeDeleteRequest;
use App\Http\Requests\Api\Panel\V1\UserChangeIndexRequest;
use App\Http\Requests\Api\Panel\V1\UserChangeStoreRequest;
use App\Http\Requests\Api\Panel\V1\UserChangeUpdateRequest;
use App\Http\Resources\Panel\V1\UserChangeResource;
use App\Models\User;
use App\Models\UserChange;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Exception;


class UserChangeController extends Controller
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


    public function index(UserChangeIndexRequest $userChangeIndexRequest)
    {
        $user = User::query()->findOrFail($userChangeIndexRequest->user_id);
        return UserChangeResource::collection($user->userChanges);
    }

    public function store(UserChangeStoreRequest $userChangeStoreRequest)
    {
        if ($userChangeStoreRequest->type == UserChangeConstant::BIRTH_DATE) {
            try {
                $userChangeStoreRequest->request->set('old', $this->getDate($userChangeStoreRequest, 'old'));
                $userChangeStoreRequest->request->set('new', $this->getDate($userChangeStoreRequest, 'new'));
            } catch (Exception $exception) {
                return success_false([[$exception->getMessage() . ' format is incorrect', $exception->getCode()]]);
            }
        }
        $user_change = UserChange::create(MagicQuery(UserChange::columns(), $userChangeStoreRequest, collect([])));
        $user_change->refresh();
        return success_true(new UserChangeResource($user_change), __('created successfully'));
    }

    public function update(UserChangeUpdateRequest $userChangeUpdateRequest)
    {
        $user_change = UserChange::query()->findOrFail($userChangeUpdateRequest->id);
        if ($userChangeUpdateRequest->type == UserChangeConstant::BIRTH_DATE) {
            try {
                $userChangeUpdateRequest->request->set('old', $this->getDate($userChangeUpdateRequest, 'old'));
                $userChangeUpdateRequest->request->set('new', $this->getDate($userChangeUpdateRequest, 'new'));
            } catch (Exception $exception) {
                return success_false([[$exception->getMessage() . ' format is incorrect', $exception->getCode()]]);
            }
        }
        $user_change->update(MagicQuery(UserChange::columns(), $userChangeUpdateRequest, collect($userChangeUpdateRequest)));
        $user_change->refresh();
        return success_true(new UserChangeResource($user_change), __('updated successfully'));
    }

    public function destroy(UserChangeDeleteRequest $userChangeDeleteRequest)
    {
        $user_change = UserChange::query()->findOrFail($userChangeDeleteRequest->id);
        $user_change->delete();
        return success_true(null, __('deleted successfully'));
    }

    private function getDate($request, $fieldName)
    {
        if ($request->has($fieldName) && !empty($request->get($fieldName))) {
            try {
                return Carbon::createFromFormat(UserCustomFormat(false), $request->get($fieldName))->format('Y-m-d'). ' 00:00:00';
            } catch (Exception $exception) {
                throw new Exception($fieldName, 422);
            }
        }
        return null;
    }
}
