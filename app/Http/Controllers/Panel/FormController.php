<?php

namespace App\Http\Controllers\Panel;

use App\Constants\FormConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\GroupRequest;
use App\Models\Country;
use App\Models\Form;
use App\Models\Group;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class FormController extends Controller
{
    protected $feature = 'forms';

    /**
     * Display a listing of the resource.
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.form.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function store(Request $request)
    {

        //
        //        $this->convert
        //        return $request->all();
        //        $validate = $this->validateForm($request);
        //        return $validate;
        //        $options = $this->makeOptionsArray($request);
        //        return json_decode($options);
        //        if (!empty($validate))
        //            $request->merge(['form_feild' => json_encode($validate)]);
        //        if (!empty($options))
        //            $request->merge(['options' => json_encode($options)]);
        //        return $request->all();
        $form = Form::create(MagicQuery(Form::columns(), $request, collect(null)));
        $form->options = $this->makeOptionsArray($request);
        $form->form_field = $this->validateForm($request);
        $form->save();

        $form->errors()->attach($request->get('errorList'));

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
        $form = Form::where(['id' => $id])->with(['errors'])->withCount([
            'structureClients',
            'structureAdmin'
        ])->first();
        return success_true($form);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(Request $request, $id)
    {

        //        $validate = $this->validateForm($request);
        //        $options = $this->makeOptionsArray($request);
        //        return $validate;
        //        if (!empty($validate))
        //            $request->merge(['form_feild' => json_encode($validate)]);
        //        if (!empty($options))
        //            $request->merge(['options' => json_encode($options)]);

        $form = Form::query()->where(['id' => $id])->first();

        $form->update(MagicQuery(Form::columns(), $request, collect($form)));
        $form->options = $this->makeOptionsArray($request);
        $form->form_field = $this->validateForm($request);
        $form->save();

        $form->errors()->detach();
        $form->errors()->attach($request->get('errorList'));

        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function destroy(Form $form)
    {
        $form->errors()->detach();
        $form->delete();
        return checkBack("destroy");
    }

    public function listJson(Request $request)
    {
        $form = Form::with(['errors'])->get();
        return success_true($form);
    }


    public function infoJson(Request $request)
    {
        $form = Form::where(['id' => $request->get('id')])
            ->with(['errors'])
            ->withCount([
            'structureClients',
            'structureAdmin'
            ])->first();
        return success_true($form);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Form::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Form::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'       => ($key + 1),
                    'type'     => $value->type,
                    'label'    => $value->label,
                    'en_label' => $value->en_label,
                    'action'   => $this->showModalButton($value->id, "formModal", 'forms.edit', null, 'ti-write') . $this->makeButton($value->id, 'forms', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    public function makeOptionsArray($request)
    {
        $list = $request->only(['options']);
        $array = [];
        if (!empty($list) && !empty($list['options'])) {
            foreach ($list['options'] as $key => $value) {
                if (!empty($value['fa_name']) && !empty($value['en_name'])) {
                    $array[] = ['key' => $key, 'fa_name' => $value['fa_name'], 'en_name' => $value['en_name']];
                }
            }
        }
        return !empty($array) ? $array : NULL;
    }

    public function validateForm($request)
    {
        $validate = null;
        switch ($request->type) {
            case FormConstant::TYPE_Checkbox:
                $validate = null;
                break;
            case FormConstant::TYPE_Done:
                $validate = null;
                break;
            case FormConstant::TYPE_Input:
                $validate = $request->only(['input_type', 'min_length', 'max_length']);
                break;
            case FormConstant::TYPE_Textarea:
                $validate = $request->only(['min_length', 'max_length']);
                break;
            case FormConstant::TYPE_Date:
                $validate = null;
                break;
            case FormConstant::TYPE_File:
                $validate = $request->only(['file_type', 'format', 'max_size', 'size_label']);
                break;
            case FormConstant::TYPE_MultiSelect:
                $validate = null;
                break;
            case FormConstant::TYPE_Radio:
                $validate = null;
                break;
            default:
                $validate = null;
                break;
        }

        $obj = [];
        if ($validate) {
            foreach ($validate as $key => $value) {
                $obj[$key] = $value;
            }
        }
        return !empty($obj) ? $obj : NULL;
    }

}
