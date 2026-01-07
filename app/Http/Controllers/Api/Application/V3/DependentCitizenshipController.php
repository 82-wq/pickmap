<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\DependentCitizenship\StoreRequest;
use App\Http\Requests\Api\Application\V3\DependentCitizenship\UpdateRequest;
use App\Http\Resources\Application\V3\DependentCitizenshipResource;
use App\Models\Dependent;
use App\Models\DependentCitizenship;

class DependentCitizenshipController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return DependentCitizenship::query()
                ->with('country:id,name,phone')
                ->where('user_id',auth()->id())->get();

//        return DependentCitizenshipResource::collection($list);
    }

    public function store(StoreRequest $req)
    {
        $data      = $req->except(['lang']);
        $dependentCitizenship = DependentCitizenship::query()->create($data);

        return ($dependentCitizenship instanceof DependentCitizenship)
            ? Response()->json(['status' => 'success', 'data' => $dependentCitizenship])
            : Response()->json(['status' => 'error', 'msg' => __('Information could not be saved')]);
    }

    public function show($dependentCitizenSipId)
    {
        return DependentCitizenship::query()
            ->with('country:id,name')
            ->where('id',$dependentCitizenSipId)
            ->where('user_id',auth()->id())
            ->firstOrFail();
    }

    public function update($dependentCitizenSipId,UpdateRequest $req)
    {
        $data      = $req->except(['lang','user_id','dependent_id']);
        $dependentCitizenShip = DependentCitizenship::query()
                    ->where('id',$dependentCitizenSipId)
                    ->where('user_id',$req->user_id)->firstOrFail();

        $dependentCitizenShip->update($data);

        return ($dependentCitizenShip instanceof DependentCitizenship)
            ? Response()->json(['status' => 'success', 'data' => $dependentCitizenShip])
            : Response()->json(['status' => 'error', 'msg' => __('undone')]);
    }

    public function destroy($dependentCitizenSipId)
    {
        $delete = DependentCitizenship::query()
            ->where('id',$dependentCitizenSipId)
            ->where('user_id',auth()->id())
            ->delete();

        return $delete
            ? Response()->json(['status' => 'success', 'msg' => __('Successfully removed')])
            : Response()->json(['status' => 'error', 'msg' => __('deleted failed')]);
    }
}
