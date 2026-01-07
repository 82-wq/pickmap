<?php

namespace App\Http\Controllers\Api\Panel\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V1\Template\DestroyRequest;
use App\Http\Requests\Api\Panel\V1\Template\StoreRequest;
use App\Http\Requests\Api\Panel\V1\Template\UpdateRequest;
use App\Http\Resources\Panel\V1\TemplateResource;
use App\Models\Template;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    protected $feature = 'template';

    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['index', 'store', 'update', 'destroy', 'show']);
        parent::__construct();
    }

    public function index()
    {
        $templates = Template::latest('id');
        $search = request()->search;

        if ($search) {
            $templates = $templates->where('title', 'LIKE', "%$search%")
                ->orWhere(function ($q) use ($search) {
                    $q->whereJsonContains('tags', $search);
                });
        }

        $data = $templates->with(['category','templateCategory'])->paginate(request()->limit);
        return response()->json([
            'data' => TemplateResource::collection($data),
            'pagination' => $this->pagination($data),
            'message' => __('created successfully'),
            'status' => 'Success'
        ], 200);
    }

    public function store(StoreRequest $request)
    {
        $template = Template::query()->create(MagicQuery(Template::columns(), $request, collect(null)));
        $template->refresh();
        $template->load('category');
        return success_true(new TemplateResource($template),__('created successfully'));
    }

    public function update(UpdateRequest $request)
    {
        $template = Template::query()->findOrFail($request->id);
        $template->update(MagicQuery(Template::columns(), $request, collect($template)));
        $template->refresh();
        $template->load('category');
        return success_true(new TemplateResource($template), __('updated successfully'));
    }

    public function destroy(DestroyRequest $request)
    {
        $template = Template::findOrFail($request->id);
        Storage::disk('uploads')->delete($template->template_file);

        $template->workExperiences()->detach();
        $template->delete();
        return success_true(null, __('deleted successfully'));
    }

    public function show()
    {
        $template = Template::where('id', request()->id)->first();
        return success_true($template);
    }

    private function pagination($data)
    {
        return [
            'total' => $data->total(),
            'count' => $data->count(),
            'per_page' => $data->perPage(),
            'current_page' => $data->currentPage(),
            'total_pages' => $data->lastPage()
        ];
    }

}
