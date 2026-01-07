<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Requests\Api\Panel\V3\Story\StoreRequest;
use App\Http\Resources\Panel\V3\StoryResource;
use App\Models\Story;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    protected $feature = 'stories';

    public function __construct() {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    public function index(Request $request)
    {
        $data = Story::Filter($request);
        if(!empty($request->get('search'))) $data = Story::WhereLike($request->get('search'));

        $data = $data->whereNull('deleted_at');
        $data = $data->orderBy(
            $request->get('order_by_key','id'),
            $request->get('order_by_value','DESC'));

        if($request->has('pagination') && !empty($request->get('pagination'))){
//            $data = $data->get();
            $data = $data->paginate($request->get('limit',5));
        }else{
            $data = $data->get();
        }

        return StoryResource::collection($data);
    }


    public function store(StoreRequest $request)
    {
        //$file = UploadFileController::upload($request->file('file'));
        $cover = UploadFileController::upload($request->file('cover'));
        $save = new Story();
        $save->user_id = $request->get('user_id');
        $save->visa_id = $request->get('visa_id');
        $save->title = $request->get('title');
        $save->content = $request->get('content');
        $save->url = $request->get('url');
        $save->sort = $request->get('sort');
        $save->type = $request->get('type');
        $save->file_link = $request->get('file_link');
        $save->cover = $cover ? $cover['url'] : null;
        $save->save();
        $save->refresh();
        return success_true(StoryResource::make($save));
    }


    public function show($id)
    {
        $data = Story::query()->find($id);
        return success_true(StoryResource::make($data));
    }

    public function update($id,Request $request)
    {
        $data = Story::query()->find($id);

        $data->user_id = $request->get('user_id');
        if(!empty($request->get('visa_id')))
            $data->visa_id = $request->get('visa_id');
        $data->title = $request->get('title');
        $data->content = $request->get('content');
        $data->url = $request->get('url');
        $data->sort = $request->get('sort');
        $data->type = $request->get('type');
        $data->file_link = $request->get('file_link');
        if($request->hasFile('cover') && !empty($request->file('cover'))){
            $cover = UploadFileController::upload($request->file('cover'));
            $data->cover = $cover ? $cover['url'] : null;
        }
        $data->update();
        $data->refresh();
        return success_true(StoryResource::make($data));
    }
    public function destroy($id)
    {
        $story = Story::find($id);
        $story->delete();
        return success_true(true,__("Delete successfully"));
    }
}
