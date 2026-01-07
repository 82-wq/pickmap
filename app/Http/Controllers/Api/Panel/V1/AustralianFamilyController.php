<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Requests\Api\Panel\V1\AustralianFamilyDeleteRequest;
use App\Http\Requests\Api\Panel\V1\AustralianFamilyIndexRequest;
use App\Http\Requests\Api\Panel\V1\AustralianFamilyStoreRequest;
use App\Http\Requests\Api\Panel\V1\AustralianFamilyUpdateRequest;
use App\Http\Resources\Panel\V1\AustralianFamilyResource;
use App\Models\AustralianFamily;
use App\Models\User;
use App\Http\Controllers\Controller;


class AustralianFamilyController extends Controller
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

    public function index(AustralianFamilyIndexRequest $australianFamilyIndexRequest)
    {
        $list = User::findOrFail($australianFamilyIndexRequest->user_id)->australianFamilies;
        return AustralianFamilyResource::collection($list);
    }

    public function store(AustralianFamilyStoreRequest $australianFamilyStoreRequest)
    {
        $australian_family = AustralianFamily::create(MagicQuery(AustralianFamily::columns(),$australianFamilyStoreRequest,collect([])));
        $australian_family->refresh();
        return success_true(new AustralianFamilyResource($australian_family),__('created successfully'));
    }

    public function update(AustralianFamilyUpdateRequest $australianFamilyUpdateRequest)
    {
        $australian_family = AustralianFamily::query()->findOrFail($australianFamilyUpdateRequest->id);
        $australian_family->update(MagicQuery(AustralianFamily::columns(),$australianFamilyUpdateRequest,collect($australianFamilyUpdateRequest)));
        $australian_family->refresh();
        return success_true(new AustralianFamilyResource($australian_family),__('updated successfully'));
    }

    public function destroy(AustralianFamilyDeleteRequest $australianFamilyDeleteRequest)
    {
        $australian_family = AustralianFamily::query()->findOrFail($australianFamilyDeleteRequest->id);
        $australian_family->delete();
        return success_true(null,__('deleted successfully'));
    }

}
