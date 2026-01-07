<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\CountryRequest;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Country;


class CountryController extends Controller
{
    protected $feature = 'countries';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.country.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('panel.country.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CountryRequest $request
     * @return RedirectResponse
     */
    public function store(CountryRequest $request)
    {
        Country::create(MagicQuery(Country::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return void
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $country = Country::where('id', $id)->first();
        return view('panel.country.form', ['country' => $country]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Country $country
     * @return Response
     */
    public function update(Request $request, Country $country)
    {
        $country->update(MagicQuery(Country::columns(), $request, collect($country)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Country $country
     *
     * @return int
     */
    public function destroy(Country $country)
    {
        $country->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Country::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Country::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'           => ($key + 1),
                    'name'         => $value->name,
                    'abbreviation' => $value->abbreviation,
                    'currency'     => $value->currency,
                    'is_visible'   => $value->show_is_flag,
                    'action'       => $this->makeButton($value->id, 'countries', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
