<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\CountryRequest;
use App\Models\CriticsAndSuggestions;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Country;


class CriticsAndSuggestionsController extends Controller
{
    protected $feature = 'critics-and-suggestions';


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
        } else {
            return view('panel.criticsAndSuggestions.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CountryRequest $request
     * @return RedirectResponse
     */
    public function store(CountryRequest $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return void
     */
    public function show($id)
    {
        $data = CriticsAndSuggestions::query()
            ->where('id', $id)->with(['user'=> function ($q) { $q->with(['applies']); }])->first();
        $data->update(['status'=>1]);
        return success_true($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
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
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = CriticsAndSuggestions::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = CriticsAndSuggestions::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->with(['user'])->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'name' => $value->user->full_name,
                    'status' => $value->status ? '<span class="badge p-1 text-center alert-success text-success">' . __('Checked') . '</span>' : '<span class="badge p-1 text-center alert-secondary">' . __('Not Checked') . '</span>',
                    'content' => shortText($value->content, 35),
                    'action' => $this->makeButton($value->id, 'critics-and-suggestions', ['modal'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
