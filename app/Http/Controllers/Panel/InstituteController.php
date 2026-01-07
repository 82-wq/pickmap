<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CityRequest;
use App\Models\City;
use App\Models\Institute;
use Illuminate\Http\Request;

class InstituteController extends Controller
{
    protected $feature = 'institutes';

    public $expect =['chunk_list_user_ids','chunk_list_apply_all_ids',
                    'chunk_list_apply_open_ids','chunk_list_apply_close_ids',
                    '_token','_method','is_chunk_apply','chunk_list_apply_ids'];

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.institutes.index');
        }
    }

    public function create()
    {
        return view('panel.institutes.form');
    }

    public function store(CityRequest $request)
    {
        Institute::query()->create($request->except($this->expect));
        return checkBack("store");
    }

    public function edit($id)
    {
        $institute = Institute::query()->where('id', $id)->with(['state','city','country'])->first();
        return view('panel.institutes.form', compact('institute'));
    }

    public function update(Request $request, $institute)
    {
        Institute::query()->where('id',$institute)->update($request->except($this->expect));
        return checkBack("update");
    }

    public function destroy(City $city)
    {
        $city->delete();
        return checkBack("destroy");
    }

    public function dataTable($request)
    {
        $q = Institute::query()->latest();
        $searchValue = $request->search['value'];
        $a = collect(AjaxParam($request));

        if ($searchValue)
            $q->where('name','LIKE',"%$searchValue%");

        if ($request->country_id)
            $q->where('country_id',$request->country_id);

        if ($request->state_id)
            $q->where('state_id',$request->state_id);


        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'country_id' => $value->country->name,
                    'state_id'   => $value->state->name,
                    'name'       => $value->name,
                    'action'     => $this->makeButton($value->id, 'institutes', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    public function show(Request $request, $institute)
    {
        $institute = Institute::query()->where('id', $institute)->firstOrFail();
        return Response()->json($institute);
    }
}
