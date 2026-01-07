<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Application\V3\DependentCertificateChange\StoreRequest;
use App\Http\Requests\Api\Application\V3\DependentCertificateChange\UpdateRequest;
use App\Http\Resources\Application\V3\UserChangeResource;
use App\Models\Dependent;
use App\Models\DependentCertificateChange;

class DependentCertificateChangesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $dependent_id = request()->get('dependent_id');
        $query = DependentCertificateChange::query()
            ->where('user_id',auth()->id());

        if ($dependent_id)
            $query = $query->where('dependent_id',$dependent_id);

        return UserChangeResource::collection($query->get());
    }

    public function store(StoreRequest $req)
    {
        $data      = $req->except(['lang']);
        $dependentCitizenship = DependentCertificateChange::query()->create($data);

        return ($dependentCitizenship instanceof DependentCertificateChange)
            ? new UserChangeResource($dependentCitizenship)
            : Response()->json(['status' => 'error', 'msg' => __('Information could not be saved')]);
    }

    public function show($certificateChangeId)
    {
        $data = DependentCertificateChange::query()
            ->where('id',$certificateChangeId)
            ->where('user_id',auth()->id())
            ->firstOrFail();

        return success_true(new UserChangeResource($data),__('updated successfully'));
    }

    public function update($certificateChangeId,UpdateRequest $req)
    {
        $data      = $req->except(['lang','user_id','dependent_id']);
        $dependentCitizenShip = DependentCertificateChange::query()
                    ->where('id',$certificateChangeId)
                    ->where('user_id',$req->user_id)->firstOrFail();

        $dependentCitizenShip->update($data);

        return ($dependentCitizenShip instanceof DependentCertificateChange)
            ? success_true(new UserChangeResource($dependentCitizenShip), __('updated successfully'))
            : Response()->json(['status' => 'error', 'msg' => __('undone')]);
    }

    public function destroy($dependentCitizenSipId)
    {
        $delete = DependentCertificateChange::query()
            ->where('id',$dependentCitizenSipId)
            ->where('user_id',auth()->id())
            ->delete();

        return $delete
            ? Response()->json(['status' => 'success', 'msg' => __('Successfully removed')])
            : Response()->json(['status' => 'error', 'msg' => __('deleted failed')]);
    }
}
