<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\WorkExperienceTemplate\DestroyRequest;
use App\Http\Requests\Api\Panel\V1\WorkExperienceTemplate\StoreRequest;
use App\Models\Template;

class WorkExperienceTemplateController extends Controller
{
    protected $feature = 'users';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['store', 'destroy']);
        $this->middleware(["permission:$this->feature.edit"])->only(['store', 'destroy']);
        $this->middleware('ChangeAllFormat');
    }

    public function store(StoreRequest $request)
    {
        $template = Template::findOrFail($request->template_id);
        $template->workExperiences()->syncWithoutDetaching($request->workExperienceId);
        return success_true(null, __('created successfully'));
    }

    public function destroy(DestroyRequest $request)
    {
        $template = Template::findOrFail($request->template_id);
        $template->workExperiences()->detach($request->workExperienceId);
        return success_true(null, __('deleted successfully'));
    }

}
