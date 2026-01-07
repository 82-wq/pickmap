<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InvitationRequest;
use App\Models\FileNote;
use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        return $this->dataTable($request);
    }

    public function show($id,Request $request)
    {
        $invitation = Invitation::query()->where(['id' => $id])->with(['state'])->first();
        if($invitation)
            return success_true($invitation);
        else
            return success_false(null,__("Nothing found"),499);
    }

    public function store(InvitationRequest $request)
    {
        $data       = $request->only(['user_id','user_id','apply_id','state_id','visa','pure_score','date_received','description']);
        $invitation = Invitation::query()->create($data);

        if ($invitation)
            $res =  Response()->json($invitation,200);
        else
            $res =  Response()->json($invitation,500);

        return $res;
    }

    public function update($id,InvitationRequest $request)
    {
        $data       = $request->only(['state_id','visa','pure_score','date_received','description']);
        $invitation = Invitation::query()->where('id',$id)->first();

        $invitation ?? abort(404);

        if ($invitation->update($data))
            $res =  Response()->json($invitation,200);
        else
            $res =  Response()->json($invitation,500);

        return $res;
    }

    public function destroy($id)
    {
        Invitation::query()->where('id',$id)->first()->delete();
        return Response()->json(['message' => 'success...']);
    }

    public function dataTable($request)
    {
        $data        = [];
        $invitations = Invitation::query()->where('apply_id',$request->apply_id)->get();

        foreach ($invitations as  $value)
        {
            $data[] = [
                'id'             => $value->id,
                'state'          => $value->getStateName(),
                'visa'           => $value->visa,
                'date_received'  => $value->date_received,
                'score'          => $value->pure_score,
                'action'         => $this->showModalButton($value->id, 'showFileNoteModal', 'invitations.show')
                                    . $this->showModalButton($value->id, 'editFileNoteModal', 'invitations.edit', null, 'ti-write ')
                                    . $this->makeButton($value->id, 'invitations', ['destroy']),
            ];
        }
        return ['recordsTotal' => $invitations->count(), 'recordsFiltered' => 0, 'data' => $data];
    }

}
