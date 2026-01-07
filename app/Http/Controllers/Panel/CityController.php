<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\CityRequest;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{

    protected $feature = 'cities';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.city.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('panel.city.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(CityRequest $request)
    {
        City::create(MagicQuery(City::columns(), $request, collect(NULL)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $city = City::query()->where('id', $id)->with('state')->first();
        return view('panel.city.form', ['city' => $city]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param CityRequest $request
     * @param City        $city
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, City $city)
    {
        $city->update(MagicQuery(City::columns(), $request, collect($city)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param City $city
     *
     * @return bool|null
     */
    public function destroy(City $city)
    {
        $city->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = City::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = City::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'country_id' => $value->state->country->name,
                    'state_id'   => $value->state->name,
                    'name'       => $value->name,
                    'action'     => $this->makeButton($value->id, 'cities', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
