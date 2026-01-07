<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\LabelRequest;
use App\Http\Controllers\Controller;
use App\Models\Apply;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Label;
use Illuminate\Routing\Redirector;


class LabelController extends Controller
{

    protected $feature = 'labels';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return array
     */
    public function index(Request $request)
    {
        return $this->dataTable($request);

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
     * @param LabelRequest $request
     * @return Response
     */
    public function store(LabelRequest $request)
    {
        Label::create(MagicQuery(Label::columns(), $request, collect(null)))->save();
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
        $Label = Label::where('id', $id)->first();
        return success_true($Label);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return void
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, $id)
    {

        if ($request->ajax()) {
            $data = json_decode($request->get("data"), true);
            foreach ($data as $key => $value) {
                Label::where(['id' => $value['id'], 'visa_id' => $request->get("visa_id")])->update([
                    'position' => $key
                ]);
            }
            return $data;
        } else {
            $Label = Label::where(['id' => $id, 'visa_id' => $request->get("visa_id")])->first();
            $Label->update(MagicQuery(Label::columns(), $request, collect($Label)));
            return checkBack("update");
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Label $Label
     *
     * @return Application|JsonResponse|Redirector|RedirectResponse
     */
    public function destroy(Label $Label)
    {

        $Label = Label::query()->where(['id'=>$Label->id])->first()->delete();
        return checkBack("destroy");
    }



    public function listJson(Request $request)
    {
        return Label::Filter($request)->orderBy('position','ASC')->get();
    }

    public function infoJson(Request $request)
    {
        return Label::Filter($request)->first();
    }

    public function dataTable($request)
    {
        $q = Label::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Label::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with('visa')->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'visa_id' => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'name' => $this->makeLabelSpan($value),
                    'en_name' => $this->makeEnLabelSpan($value),
                    'bg_color' => $value->bg_color,
                    'text_color' => $value->text_color,
                    'position' => $value->position,
                    'action' => $this->makeButton($value->id, 'labels', ['destroy']) .
                        $this->showModalButton($value->id, 'editLabelModal', 'labels.edit', null, 'ti-write ')
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
