<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\UserAlert\StoreRequest;
use App\Http\Requests\Api\Panel\V1\UserAlert\UpdateRequest;
use App\Http\Resources\Panel\V1\UserAlertResource;
use App\Models\UserAlert;

class UserAlertController extends Controller
{
    protected $feature = 'user_alert';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index()
    {
        $alert = UserAlert::with(['visas', 'repeat']);
        $search = request()->search;

        // set limit
        $limit = request()->limit;
        if(!in_array($limit, [10,20,50,100,200])){
            $limit = 10;
        }

        // search description OR tags
        if ($search) {
            $alert = $alert->where(function ($q) use ($search) {
                $q->where('en_name', 'LIKE', "%$search%")
                    ->orWhere('fa_name', 'LIKE', "%$search%")
                    ->orWhere('en_slug', 'LIKE', "%$search%");
            });
        }

        return UserAlertResource::collection($alert->paginate($limit));
    }

    public function store(StoreRequest $request)
    {
        $alert = UserAlert::create(MagicQuery(UserAlert::columns(), collect($request->validated()), collect(null)));
        $alert->visas()->sync($request->visas);
        return success_true(new UserAlertResource($alert),__('created successfully'));
    }

    public function show($id)
    {
        $alert = UserAlert::where('id', $id)
            ->with(['visas', 'repeat'])
            ->first();
        return success_true($alert);
    }

    public function update(UpdateRequest $request)
    {
        $alert = UserAlert::findOrFail($request->id);
        $alert->update(MagicQuery(UserAlert::columns(), collect($request->validated()), collect($alert)));
        $alert->visas()->sync($request->visas);
        $alert->refresh();
        return success_true(new UserAlertResource($alert), __('updated successfully'));
    }

    public function destroy($id)
    {
        $alert = UserAlert::findOrFail($id);
        $alert->visas()->detach();
        $alert->repeat()->delete();
        $alert->delete();
        return success_true(null, __('deleted successfully'));
    }
}
