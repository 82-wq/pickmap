<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\SurveyQuestionItem\StoreRequest;
use App\Http\Requests\Api\Panel\V3\SurveyQuestionItem\UpdateRequest;
use App\Http\Resources\Panel\V3\SurveyQuestionItemsResource;
use App\Http\Resources\Panel\V3\SurveyQuestionResource;
use App\Http\Resources\Panel\V3\SurveyResource;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionItems;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SurveyQuestionItemController extends Controller
{
    protected $feature = 'survey';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $list = SurveyQuestionItems::Filter($request);
        if($request->has('search')) $list = SurveyQuestionItems::WhereLike($request->get('search'));
        $list = $list->whereNull('deleted_at')->paginate($request->get('limit', 10));
        return SurveyQuestionItemsResource::collection($list);
    }

    public function store(StoreRequest $request)
    {

        $save = SurveyQuestionItems::query()->create(MagicQuery(SurveyQuestionItems::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new SurveyQuestionItemsResource($save),__("Save Successfully"));
    }

    /**
     * parameters:
     * id = int => survey.id
     **/
    public function update($id,UpdateRequest $request)
    {
        $save = SurveyQuestionItems::query()->where(['id'=>$id])->whereNull('deleted_at')->firstOrFail();
        $save->update(MagicQuery(SurveyQuestionItems::columns(), collect($request->validated()), collect([])));
        $save->refresh();
        return success_true(new SurveyQuestionItemsResource($save),__("Update Successfully"));
    }

    /**
     * parameters:
     * id = int => survey.id
     **/
    public function show($id)
    {
        $item = SurveyQuestion::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new SurveyQuestionResource($item));
    }

    /**
     * parameters:
     * id = int => survey.id
     **/
    public function destroy($id)
    {
        if(in_array('superAdmin',auth()->user()->roles->pluck('name')->toArray())){
            SurveyQuestionItems::query()->where(['id'=>$id])->update(['deleted_at'=>Carbon::now()]);
            return success_true(true,__("Delete Successfully"));
        }
        if(in_array('survey.destroy',auth()->user()->permissions->pluck('name')->toArray())){
            SurveyQuestionItems::query()->where(['id'=>$id])->update(['deleted_at'=>Carbon::now()]);
            return success_true(true,__("Delete Successfully"));
        }

    }


    public function sortable(Request $request)
    {
        if($request->has('obj')){
            $obj = json_decode($request->get('obj'));
            if(sizeof($obj) > 0)
            {
                foreach ($obj as $item){
                    SurveyQuestion::query()->where(['id'=> $item->id])->update(['position'=>$item->position]);
                }
                return success_true(true,__("Update Successfully"));
            }
        }

    }
}
