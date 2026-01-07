<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\StepRequest;
use App\Models\Step;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class StepController extends Controller
{
    protected $feature = 'steps';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return array
     */
    public function index(Request $request)
    {
        return null;
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.step.index');
        }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StepRequest $request
     * @return Response
     */
    public function store(StepRequest $request)
    {
        return null;
        Step::create(MagicQuery(Step::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        return null;
        $step = Step::where(['id' => $id])->first();
        return success_true($step);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return null;
        $step = Step::where('id', $id)->first();
        return view('panel.visa.officerStepEdit', ['step' => $step]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, $id)
    {
        return null;
        if ($request->ajax()) {
            $data = json_decode($request->get('data'), true);
            foreach ($data as $key => $value) {
                Step::where(['id' => $value['id'], 'visa_id' => $request->visa_id])->update([
                    'position'  => $key,
                    'parent_id' => $value['parent'] == '#' ? 0 : $value['parent']
                ]);
            }
            return $data;
        }
        else {
            $step = Step::where(['id'=>$id])->first();
            $step->update(MagicQuery(Step::columns(), $request, collect($step)));
            return checkBack("update");
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Step $step
     *
     * @return Response
     */
    public function destroy(Step $step)
    {
        return null;
        $step->delete();
        return checkBack("destroy");
    }


    public function dataTable($request)
    {
        return null;
        $q = Step::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Step::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with(['visa', 'parent'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'        => ($key + 1),
                    'visa_id'   => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'parent_id' => !empty($value->parent) ? $value->parent->name : '',
                    'name'      => $value->name,
                    'en_name'      => $value->en_name,
                    'position'  => $value->position,
                    'action'   => $this->makeButton($value->id, 'steps', ['destroy']) .
                        $this->showModalButton($value->id,'editStepModal','steps.edit',null,'ti-write')
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
