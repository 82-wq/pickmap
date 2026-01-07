<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Constants\UserConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Gap\DeleteRequest;
use App\Http\Requests\Api\Panel\V1\Gap\IndexRequest;
use App\Http\Requests\Api\Panel\V1\Gap\StoreRequest;
use App\Http\Requests\Api\Panel\V1\Gap\UpdateRequest;
use App\Http\Resources\Panel\V1\GapResource;
use App\Models\Gap;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class GapController extends Controller
{

    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store', 'update', 'destroy', 'index']);
        parent::__construct();
    }

    public function index(IndexRequest $request)
    {
        $user = User::query()->where('id', $request->user_id)->with('gaps')->first();
        return success_true([
            'gap_status' => $user->gap_status,
            'status'     => UserConstant::STATUS_OF_RESUME,
            'gaps'       => GapResource::collection($user->gaps)
        ]);
    }

    public function store(StoreRequest $request)
    {
        $gap = Gap::query()->create(MagicQuery(Gap::columns(), $request, collect()));
        $gap->refresh();
        return success_true(new GapResource($gap), __('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        $gap = Gap::query()->findOrFail($request->id);
        $gap->update(MagicQuery(Gap::columns(), $request, collect($gap)));
        $gap->refresh();
        return success_true(new GapResource($gap), __('updated successfully'));
    }

    public function destroy(DeleteRequest $request)
    {
        $gap = Gap::query()->findOrFail($request->id);
        foreach ($gap->userMedias as $media) {
            Storage::disk('uploads')->delete($media->file);
        }

        $gap->userMedias()->delete();
        $gap->delete();
        return success_true(null, __('deleted successfully'));
    }

}
