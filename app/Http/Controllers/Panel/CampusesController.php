<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CampusRequest;
use App\Models\Campus;
use App\Models\EOI;
use Illuminate\Http\Request;

class CampusesController extends Controller
{
    public function index(Request $req)
    {
        if($req->ajax())
            return $this->dataTable($req);
        else
            return view('panel.campuses.index');
    }

    public function edit($id)
    {
        $campus = Campus::query()->where('id',$id)->first();
        return view('panel.campuses.form',compact('campus'));
    }

    public function create()
    {
        return view('panel.campuses.form');
    }

    public function store(CampusRequest $request)
    {
        $data   = $request->only(['name','institute_id','min_cost_dorm','max_cost_dorm','number_of_weeks']);
        $campus = Campus::query()->create($data);

        $msg = $campus ? __('created successfully') : __('Information could not be saved');
        return redirect()->route('campuses.index',compact('msg'));
    }

    public function update($id,CampusRequest $request)
    {
        $data   = $request->only(['name','institute_id','min_cost_dorm','max_cost_dorm','number_of_weeks']);
        $campus    = Campus::query()->where('id',$id)->first();

            $campus ?? abort(404);

        $msg = $campus->update($data) ? __('update successfully') : __('Information could not be saved');

        return redirect()->route('campuses.index',compact('msg'));
    }

    public function destroy($id)
    {
        Campus::query()->where('id',$id)->delete();
        return Response()->json(['message' => 'success...']);
    }

    public function dataTable($request)
    {
        $data        = [];
        $campuses = Campus::query()->latest();

        if ($request->institute_id)
            $campuses->where('institute_id',$request->institute_id);

        $campuses = $campuses->get();
        foreach ($campuses as  $value)
        {
            $data[] = [
                'id'             => $value->id,
                'institute_id'   => $value->institute_id,
                'institute_name' => $value->institute->name,
                'name'           => $value->name,
                'min_cost_dorm'  => $value->min_cost_dorm,
                'max_cost_dorm'  => $value->max_cost_dorm,
                'number_of_weeks'=> $value->number_of_weeks,
                'action'         => '<a class="action-icon ti-write" href="'.route('campuses.edit',['campus' => $value->id]).'" ><i class="ti-write "></i></a>'
                    . $this->makeButton($value->id, 'campuses', ['destroy']),
            ];
        }
        return ['recordsTotal' => $campuses->count(), 'recordsFiltered' => 0, 'data' => $data];
    }
}
