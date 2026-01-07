<?php

namespace App\Http\Controllers\Panel;

use Illuminate\Contracts\Foundation\Application;
use App\Http\Requests\Panel\VisaRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\Factory;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Visa;

class VisaController extends Controller
{

    protected $feature = 'visas';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.visa.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View|Response
     */
    public function create()
    {
        return view('panel.visa.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param VisaRequest $request
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function store(VisaRequest $request)
    {
        $visa = Visa::create(MagicQuery(Visa::columns(), $request, collect(null)));
        $visa->lineups()->sync($request->visa_id);
        $visa->documents()->sync($request->document_id);
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function show($id)
    {
        $visa = Visa::where('id', $id)->with(['executiveSteps', 'accountingSteps', 'officerStep', 'labels'])->first();
        $executiveSteps = $this->makeTreeItems($visa->executiveSteps);
        $accountingSteps = $this->makeTreeItems($visa->accountingSteps);
        $officerStep = $this->makeTreeItems($visa->officerStep);
        $labels = $this->makeTreeItems($visa->labels);
        return view('panel.visa.show', [
            'visa'            => $visa,
            'executiveSteps'  => $executiveSteps,
            'accountingSteps' => $accountingSteps,
            'officerStep'     => $officerStep,
            'labels'          => $labels
        ]);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Application|Factory|View|Response
     */
    public function edit($id)
    {
        $visa = Visa::where('id', $id)->with(['lineups','documents'])->first();
        return view('panel.visa.form', ['visa' => $visa]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param VisaRequest $request
     * @param Visa        $visa
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(VisaRequest $request, Visa $visa)
    {
        $visa->update(MagicQuery(Visa::columns(), $request, collect($visa)));
        $visa->lineups()->sync($request->lineup_id);
        $visa->documents()->sync($request->document_id);
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function destroy($id)
    {
        $visa = Visa::findOrFail($id);
        Storage::delete($visa->image_path);
        $visa->delete();
        return checkBack("destroy");
    }


    public function listJson(Request $request)
    {
        $visa = Visa::where('id', $request->get('id'))->with(['executiveSteps', 'accountingSteps', 'officerStep', 'labels'])->first();
        $executiveSteps = $this->makeTreeItems($visa->executiveSteps);
        $accountingSteps = $this->makeTreeItems($visa->accountingSteps);
        $officerStep = $this->makeTreeItems($visa->officerStep);
        $labels = $this->makeTreeItems($visa->labels);
        $result = [
            'visa' =>  $visa,
            'executiveSteps' => $executiveSteps,
            'accountingSteps' => $accountingSteps,
            'officerStep' => $officerStep,
            'labels' => $labels,
        ];
        return success_true($result);
    }

    public function infoJson(Request $request)
    {
        return Visa::Filter($request)->first();
    }


    function makeTreeItems($array)
    {
        $result = [];
        if (!empty($array)) {
            foreach ($array as $value) {
                $result[] = [
                    'id'     => $value->id,
                    'text'   => $value->name,
                    'parent' => !empty($value->parent_id) ? $value->parent_id : '#'
                ];
            }
        }
        return $result;
    }


    public function dataTable($request)
    {
        $q = Visa::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Visa::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'          => ($key + 1),
                    'image'       => $this->makeImageTag($value->image_path, 'img-circle', 'visa image', '30px', '30px'),
                    'name'        => $this->visaButton($value->id,$value->just_name) ,
                    'type'        => $value->type,
                    'subclass'        => $value->subclass,
                    'description' => shortText($value->description),
                    'currency'    => $value->currency,
                    'action'      => $this->makeButton($value->id, 'visas', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
