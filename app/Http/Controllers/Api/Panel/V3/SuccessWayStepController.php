<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\SuccessWayStepResource;
use App\Models\SuccessWayStep;
use Illuminate\Http\Request;

class SuccessWayStepController extends Controller
{

    public function show($id,Request $request)
    {
        $data = SuccessWayStep::find($id);
        return success_true(SuccessWayStepResource::make($data));
    }
    public function store(Request $request)
    {
        $request->validate([
            'success_ways_id' => ['required', 'integer', 'exists:success_ways,id'],
            'name' => 'required',
            'description' => 'nullable',
            'image' => 'nullable',
                           ]);

        $save = SuccessWayStep::create(MagicQuery(SuccessWayStep::columns(),$request,collect([])));
        $save->refresh();

        return success_true(SuccessWayStepResource::make($save));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'success_ways_id' => ['required', 'integer', 'exists:success_ways,id'],
            'name' => 'required',
            'description' => 'nullable',
            'image' => 'nullable',
                           ]);

        $data = SuccessWayStep::find($id);
        $data->update(MagicQuery(['name','description'],$request,$data));
        $data->refresh();
        if($request->hasFile('image')){
            $data->update(MagicQuery(['image'], $request, $data));
            $data->refresh();
        }

        return success_true(SuccessWayStepResource::make($data));
    }

    public function destroy($id, Request $request)
    {
        $delete = SuccessWayStep::query()->where(['id'=>$id])->firstOrFail();
        $delete->delete();
        return success_true(true,__("Deleted successfully"));
    }
    public function sortable(Request $request)
    {
        if($request->has('obj')){
            $obj = json_decode($request->get('obj'));
            if(sizeof($obj) > 0)
            {
                foreach ($obj as $item){
                    SuccessWayStep::query()->where(['id'=> $item->id])->update(['position'=>$item->position]);
                }
                return success_true(true,__("Update Successfully"));
            }
        }
    }
}
