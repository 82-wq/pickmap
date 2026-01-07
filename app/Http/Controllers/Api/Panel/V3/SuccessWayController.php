<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\Panel\V3\SuccessWayResource;
use App\Models\SuccessWay;
use App\Models\SuccessWayStep;
use Illuminate\Http\Request;

class SuccessWayController extends Controller
{
    protected $feature = 'success-ways';

    public function index(Request $request)
    {
        $data = SuccessWay::Filter($request)
            ->paginate($request->get('limit', 10));
        return SuccessWayResource::collection($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'visa_id' =>    'required|exists:visas,id',
                           ]);
        $data = SuccessWay::create(MagicQuery(SuccessWay::columns(),$request,collect([])));
        $data->refresh();
        return success_true(SuccessWayResource::make($data));
    }

    public function update($id,Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'visa_id' =>    'required|exists:visas,id',
                           ]);
        $data = SuccessWay::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(SuccessWay::columns(),$request,$data));
        $data->refresh();
        return success_true(SuccessWayResource::make($data));
    }

    public function show($id,Request $request)
    {
        $data = SuccessWay::query()
            ->where(['id'=>$id])
            ->with(['successWaySteps'])
            ->firstOrFail();
        return success_true(SuccessWayResource::make($data));
    }


    public function destroy($id,Request $request)
    {
        $data = SuccessWay::query()->where(['id'=>$id])->firstOrFail();
        $data->delete();
        $data = SuccessWayStep::query()->where(['success_ways_id'=>$id])->delete();

        return success_true(true,__("Deleted successfully"));
    }
}
