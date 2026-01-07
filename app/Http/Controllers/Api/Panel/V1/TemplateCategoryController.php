<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\TemplateCategory\DeleteRequest;
use App\Http\Requests\Api\Panel\V1\TemplateCategory\StoreRequest;
use App\Http\Requests\Api\Panel\V1\TemplateCategory\UpdateRequest;
use App\Http\Resources\Panel\V1\TemplateCategoryResource;
use App\Models\TemplateCategory;
use function Clue\StreamFilter\fun;

class TemplateCategoryController extends Controller
{
    protected $feature = 'template';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store', 'update', 'destroy']);
        parent::__construct();
    }

    public function index()
    {
        $data = TemplateCategory::query()->with([
            'templates','visa'
        ])->get();
        return TemplateCategoryResource::collection($data);
    }

    public function store(StoreRequest $request)
    {
        $templateCategory = TemplateCategory::query()->create(MagicQuery(TemplateCategory::columns(), collect($request->validated()), collect([])));
        return success_true(TemplateCategoryResource::make($templateCategory), __("created successfully"));
    }

    public function update(UpdateRequest $request)
    {
        $validated = $request->validated();
        $templateCategory = TemplateCategory::query()->findOrFail($validated['id']);
        $templateCategory->update(MagicQuery(TemplateCategory::columns(),collect($validated),collect($templateCategory)));
        $templateCategory->refresh();
        return success_true(TemplateCategoryResource::make($templateCategory),__("updated successfully"));
    }

    public function destroy(DeleteRequest $request)
    {
        $validated = $request->validated();
        $templateCategory = TemplateCategory::query()->where('id',$validated['id'])->first();
        $templateCategory->templates()->update([
            'category_id' => null
        ]);
        $templateCategory->delete();
        return success_true(null,__('deleted successfully'));
    }


}
