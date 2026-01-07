<?php

namespace App\Http\Controllers\Api\Panel\V3;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Invitation\UpdateRequest;
use App\Http\Requests\Api\Panel\V3\Invitation\StoreRequest;
use App\Http\Resources\Panel\V3\InvitationResource;
use App\Models\Invitation;
use Illuminate\Http\Request;
use mysql_xdevapi\Exception;


class InvitationsController extends Controller
{

    protected $feature = 'invitations';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {
        $tickets = Invitation::Filter($request);
        if (!empty($request->get('search'))) {
            $tickets = Invitation::WhereLike($request->get('search'));
        }
        $tickets = $tickets->orderBy('created_at',$request->get('order_by','DESC'));
        $tickets = $tickets->with(['state'])->paginate($request->get('limit',10));
        return InvitationResource::collection($tickets);
    }

    public function show($id,Request $request)
    {
        $data = Invitation::query()->where(['id'=>$id])->firstOrFail();
        return success_true(new InvitationResource($data));
    }

    public function store(StoreRequest $storeRequest)
    {
        $data = Invitation::create(MagicQuery(Invitation::columns(), collect($storeRequest->validated()), collect([])));
        $data->refresh();
        return success_true(new InvitationResource($data),__('created successfully'));
    }

    public function update($id,UpdateRequest $updateRequest)
    {
        $data = Invitation::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(Invitation::columns(), collect($updateRequest->validated()), collect([$updateRequest])));
        $data->refresh();
        return success_true(new InvitationResource($data),__('update successfully'));
    }

    public function destroy($id,Request $request)
    {
        Invitation::query()->where(['id'=>$id])->first()->delete();
        return success_true('',__("Deleted successfully"));
    }

}
