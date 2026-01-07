<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InvitationRequest;
use App\Models\Apply;
use App\Models\EOI_Invitation;
use App\Models\FileNote;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Response;

// delete
class EOIInvitationsController extends Controller
{
    public function index(Request $request)
    {
        $apply = Apply::where('id',request()->get('apply_id'))->with('eoi')->firstOrFail();
        return view('panel.invitation.eoi-invitation-component',compact('apply'));
    }

    public function show($id)
    {
        $EOI_Invitation = EOI_Invitation::query()->where(['id' => $id])->first();
        if($EOI_Invitation)
            return success_true($EOI_Invitation);
        else
            return success_false(null,__("Nothing found"),499);
    }

    public function store(Request $request)
    {
        $eoiFields = ['user_id','apply_id','state_id','eoi_update_date','subclass','description_eoi','parent_id','username','password'];
        $invitationFields = array_merge($eoiFields,['course_code','pure_score','date_initial_invitation','date_received','description_invitation']);

        if ($request->invitationStatus == 'no' || $request->parent_id)
            $data       = $request->only($eoiFields);
        else
            $data       = $request->only($invitationFields);

        $data['operator_id'] = auth()->id();
        $query = EOI_Invitation::query();
        if($request->id)
            $invitation = $query->where('id',$request->id)->update($data);
        else
            $invitation = $query->create($data);

        if ($invitation)
            $res =  Response()->json($invitation,200);
        else
            $res =  Response()->json($invitation,500);

        return $res;
    }

    public function upload(Request $request)
    {
        $this->validate($request,[
            'file'      => 'mimes:png,jpg,pdf,doc,docx',
            'fileType'  => 'required|in:eoi_file,eoi_point_file',
            'id'        => 'nullable'
        ]);
        $path  = $request->file->store('public/eoi-files');
        $query = EOI_Invitation::query();
        if ($path)
        {
            if ($request->id)
            {
                $eoi_invitation = $query->where('id',$request->id)->update([
                    $request->fileType => $path,
                    'operator_id'      => auth()->id()
                ]);
                $eoi_invitation = $query->where('id',$request->id)->first();
            }
            else
            {
                $eoi_invitation = $query->create([
                    $request->fileType => $path,
                    'user_id'          => $request->user_id,
                    'apply_id'         => $request->apply_id,
                    'operator_id'      => auth()->id()
                ]);
            }


            return Response()->json($eoi_invitation);
        }

        return Response()->json(['status' => 'error','message' => 'problem in saving file'],500);
    }

    public function update($id,Request $request)
    {
        $eoiFields = ['user_id','apply_id','state_id','eoi_update_date','subclass','description_eoi','status','username','password'];
        $invitationFields = array_merge($eoiFields,['course_code','pure_score','date_initial_invitation','date_received','description_invitation']);

        if ($request->invitationStatus == 'no')
        {
            $data       = $request->only($eoiFields);
            $data['date_received'] = null;
            $data['pure_score'] = null;
            $data['course_code'] = null;
            $data['date_initial_invitation'] = null;
            $data['description_invitation'] = null;
        }
        else
        {
            $data       = $request->only($invitationFields);
        }

        $invitation = EOI_Invitation::query()->where('id',$id)->first();


        $invitation ?? abort(404);

        if ($invitation->update($data))
            $res =  Response()->json($invitation,200);
        else
            $res =  Response()->json(['status' => 'error','message' => 'error in saving...'],500);

        return $res;
    }

    public function destroy($id)
    {
        EOI_Invitation::query()->where('id',$id)->delete();
        return Response()->json(['message' => 'success...']);
    }

    public function dataTable($request)
    {
        $data        = [];
        $invitations = EOI_Invitation::query()->where('apply_id',$request->apply_id)->get();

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
