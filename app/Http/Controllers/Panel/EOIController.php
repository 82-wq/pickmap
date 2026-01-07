<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\EOIRequest;
use App\Models\EOI;
use Illuminate\Http\Request;

class EOIController extends Controller
{
    public function index(Request $request)
    {
        return $this->dataTable($request);
    }

    public function store(EOIRequest $request)
    {
        $data       = $request->only(['user_id','apply_id','eoi_update_date','description']);
        $invitation = EOI::query()->create($data);

        if ($invitation)
            $res =  Response()->json($invitation,200);
        else
            $res =  Response()->json($invitation,500);

        return $res;
    }

    public function show($id,Request $request)
    {
        $eoi = EOI::query()->where(['id' => $id])->first();
        if($eoi)
            return success_true($eoi);
        else
            return success_false(null,__("Nothing found"),499);
    }

    public function update($id,EOIRequest $request)
    {
        $data       = $request->only(['eoi_update_date','description']);
        $eoi        = EOI::query()->where('id',$id)->first();

        $eoi ?? abort(404);

        if ($eoi->update($data))
            $res =  Response()->json($eoi,200);
        else
            $res =  Response()->json($eoi,500);

        return $res;
    }

    public function destroy($id)
    {
        EOI::query()->where('id',$id)->delete();
        return Response()->json(['message' => 'success...']);
    }

    public function dataTable($request)
    {
        $data        = [];
        $eois = EOI::query()->where('apply_id',$request->apply_id)->get();

        foreach ($eois as  $value)
        {
            $countDesc = strlen($value->description) ;
            $desc      = mb_substr($value->description,0,32);
            $desc      = $countDesc > 32 ? $desc.'[ ادامه ]' : $desc ;

            $data[] = [
                'id'             => $value->id,
                'eoi_update_date'=> $value->eoi_update_date,
                'description'    => $desc,
                'action'         => $this->showModalButton($value->id, 'showEOIModal', 'eoi.show')
                    . $this->showModalButton($value->id, 'editEOIModal', 'eoi.edit', null, 'ti-write ')
                    . $this->makeButton($value->id, 'eoi', ['destroy']),
            ];
        }
        return ['recordsTotal' => $eois->count(), 'recordsFiltered' => 0, 'data' => $data];
    }
}
