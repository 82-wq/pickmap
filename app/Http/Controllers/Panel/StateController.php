<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\StateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\State;


class StateController extends Controller
{

    protected $feature = 'states';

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
            return view('panel.state.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('panel.state.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StateRequest $request
     * @return Response
     */
    public function store(StateRequest $request)
    {
        State::create(MagicQuery(State::columns(), $request, collect(null)))->save();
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
        $state = State::where('id', $id)->first();
        return view('panel.state.form', ['state' => $state]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param StateRequest $request
     * @param State        $state
     * @return Response
     */
    public function update(StateRequest $request, State $state)
    {
        $state->update(MagicQuery(State::columns(), $request, collect($state)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param State $state
     *
     * @return bool
     */
    public function destroy(State $state)
    {
        $state->delete();
        return checkBack("destroy");
    }


    public function dataTable($request)
    {
        $q = State::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = State::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with('country')->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'         => ($key + 1),
                    'country_id' => $value->country->name,
                    'name'       => $value->name,
                    'action'     => $this->makeButton($value->id, 'states', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
