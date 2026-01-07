<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\MotivationalRequest;
use App\Http\Controllers\Controller;
use App\Models\Motivational;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MotivationalController extends Controller
{

    protected $feature = 'motivational';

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
            return view('panel.motivational.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('panel.motivational.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param MotivationalRequest $request
     * @return Response
     */
    public function store(MotivationalRequest $request)
    {
        Motivational::query()->create(MagicQuery(Motivational::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Motivational|Motivational[]|Collection|Model|null
     */
    public function show($id)
    {
        return Motivational::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return void
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param MotivationalRequest $request
     * @param int        $id
     * @return void
     */
    public function update(MotivationalRequest $request, $id)
    {
        $motivational =  Motivational::where(['id'=>$id])->first();
        $motivational->update(MagicQuery(Motivational::columns(), $request, collect($motivational)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Motivational $motivational
     *
     * @return bool
     */
    public function destroy(Motivational $motivational)
    {
        return $motivational->delete();
    }



    public function dataTable($request)
    {
        $q = Motivational::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Motivational::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $action =  $this->showModalButton($value->id,'motivationalShowModal','motivational.show')
                        . $this->showModalButton($value->id, "editMotivationalModal", 'motivational.edit', null, 'ti-write')
                    . $this->makeButton($value->id, 'motivational', ['destroy']);
                $data[] = [
                    'id'       => ($key + 1),
                    'sentence' => $value->sentence,
                    'en_sentence' => $value->en_sentence,
                    'action'   => $action,
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
