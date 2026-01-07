<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\SuccessWayConstant;
use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\SuccessWayCategoryResource;
use App\Models\SuccessWayCategory;
use Illuminate\Http\Request;

class SuccessWayCategoryController extends Controller
{
    protected $feature = 'success-ways';
    public function index(Request $request)
    {
        $data = SuccessWayCategory::query()
//            ->where(['parent_id' => null])
//            ->with(['children' => function ($query) {
//                $query->with(['children' => function ($query) {
//                    $query->with(['children']);
//                }]);
//            }])
            ->get();
        return success_true(SuccessWayCategoryResource::collection($data));
    }

    public function show($id)
    {
        $data = SuccessWayCategory::query()->where(['id'=>$id])->firstOrFail();
        return success_true(SuccessWayCategoryResource::make($data));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
            'parent_id'=> 'nullable|exists:success_way_categories,id',
            'type'=>'required|string|in:'.implode(',',SuccessWayConstant::SuccessWayCategory_TYPES),
            'for_step' => 'nullable',
                           ]);

        $data = SuccessWayCategory::create(MagicQuery(SuccessWayCategory::columns(),$request,collect([])));
        $data->refresh();
        return success_true(SuccessWayCategoryResource::make($data));
    }

    public function update($id,Request $request)
    {
        $request->validate([
                               'name'=>'required|string',
                               'parent_id'=> 'nullable|exists:success_way_categories,id',
                               'type'=>'required|string|in:'.implode(',',SuccessWayConstant::SuccessWayCategory_TYPES),
                               'for_step' => 'nullable',
                           ]);
        $data = SuccessWayCategory::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(SuccessWayCategory::columns(),$request,$data));
        $data->refresh();
        return success_true(SuccessWayCategoryResource::make($data));
    }

    public function destroy($id,Request $request)
    {
        $data = SuccessWayCategory::query()->where(['id'=>$id])->firstOrFail();
        $data->delete();
        return success_true(true,__("Delete successfully"));
    }
}
