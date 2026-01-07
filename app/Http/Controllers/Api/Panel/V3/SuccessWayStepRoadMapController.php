<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\SuccessWayStepResource;
use App\Http\Resources\Panel\V3\SuccessWayStepRoadMapResource;
use App\Models\SuccessWayStep;
use App\Models\SuccessWayStepRoadMap;
use Illuminate\Http\Request;

class SuccessWayStepRoadMapController extends Controller
{

    public function index(Request $request)
    {
        $data = SuccessWayStepRoadMap::Filter($request)->orderBy('position','ASC')->get();
        return success_true(SuccessWayStepRoadMapResource::collection($data));
    }

    public function show($id, Request $request)
    {
        $data = SuccessWayStepRoadMap::find($id);
        return success_true(SuccessWayStepRoadMapResource::make($data));
    }

    public function store(Request $request)
    {
        $request->validate([
            'success_way_steps_id' => ['required', 'integer', 'exists:success_way_steps,id'],
            'name' => 'required',
            'description' => 'nullable',
            'link' => 'required|string',
            'image' => 'nullable',
        ]);

        $save = SuccessWayStepRoadMap::create(MagicQuery(SuccessWayStepRoadMap::columns(), $request, collect([])));
        $save->refresh();

        return success_true(SuccessWayStepRoadMapResource::make($save));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'success_way_steps_id' => ['required', 'integer', 'exists:success_way_steps,id'],
            'name' => 'required',
            'description' => 'nullable',
            'image' => 'nullable',
            'link' => 'nullable',
        ]);

        $data = SuccessWayStepRoadMap::find($id);
        $data->update(MagicQuery(['name', 'description','link'], $request, $data));
        $data->refresh();
        if($request->hasFile('image')){
            $data->update(MagicQuery(['image'], $request, $data));
            $data->refresh();
        }

        return success_true(SuccessWayStepRoadMapResource::make($data));
    }

    public function destroy($id, Request $request)
    {
        $delete = SuccessWayStepRoadMap::query()->where(['id' => $id])->firstOrFail();
        $delete->delete();
        return success_true(true, __("Deleted successfully"));
    }

    public function sortable(Request $request)
    {
        if ($request->has('obj')) {
            $obj = json_decode($request->get('obj'));
            if (sizeof($obj) > 0) {
                foreach ($obj as $item) {
                    SuccessWayStepRoadMap::query()->where(['id' => $item->id])->update(['position' => $item->position]);
                }
                return success_true(true, __("Update Successfully"));
            }
        }
    }
}
