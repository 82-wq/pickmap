<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Requests\Api\Panel\V3\Compass\StoreRequest;
use App\Http\Resources\Panel\V3\CompassResource;
use App\Http\Resources\Panel\V3\StoryResource;
use App\Models\Compass;
use App\Models\Story;
use Illuminate\Http\Request;

class CompassController extends Controller
{
    protected $feature = 'compasses';

    public function __construct() {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }


    public function index(Request $request)
    {
        $data = Compass::Filter($request);
        if(!empty($request->get('search'))) $data = Compass::WhereLike($request->get('search'));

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

        return CompassResource::collection($data);
    }


    public function store(StoreRequest $request)
    {
        //$file = UploadFileController::upload($request->file('file'));
        $cover = UploadFileController::upload($request->file('cover'));
        $save = new Compass();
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
        return success_true(CompassResource::make($save));
    }

    public function destroy($id)
    {
        $story = Compass::find($id);
        $story->delete();
        return success_true(true,__("Delete successfully"));
    }
}
