<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Survey\StoreRequest;
use App\Http\Requests\Api\Panel\V3\Survey\UpdateRequest;
use App\Http\Resources\Panel\V3\SurveyResource;
use App\Models\Survey;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    protected $feature = 'survey';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $list = Survey::Filter($request);
        if($request->has('search')) $list = Survey::WhereLike($request->get('search'));
        $list = $list->whereNull('deleted_at')->paginate($request->get('limit', 10));
        return SurveyResource::collection($list);
    }

    public function store(StoreRequest $request)
    {
        $save = Survey::query()->create(MagicQuery(Survey::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new SurveyResource($save),__("Save Successfully"));
    }

    /**
     * parameters:
     * id = int => survey.id
     **/
    public function update($id,UpdateRequest $request)
    {
        $save = Survey::query()->where(['id'=>$id])->firstOrFail();
        $save->update(MagicQuery(Survey::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new SurveyResource($save),__("Update Successfully"));
    }

    /**
     * parameters:
     * id = int => survey.id
     **/
    public function show($id)
    {
        $item = Survey::query()->where(['id'=>$id])->with(['surveyQuestions'])->firstOrFail();
        return success_true(new SurveyResource($item));
    }

    /**
     * parameters:
     * id = int => survey.id
     **/
    public function destroy($id)
    {
        if(in_array('superAdmin',auth()->user()->roles->pluck('name')->toArray())){
            Survey::query()->where(['id'=>$id])->first()->update(['deleted_at'=>Carbon::now()]);
            return success_true(true,__("Delete Successfully"));
        }
        if(in_array('survey.destroy',auth()->user()->permissions->pluck('name')->toArray())){
            Survey::query()->where(['id'=>$id])->first()->update(['deleted_at'=>Carbon::now()]);
            return success_true(true,__("Delete Successfully"));
        }

    }
}
