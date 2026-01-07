<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ErrorRequest;
use App\Models\Error;
use App\Models\Form;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;

class ErrorController extends Controller
{
    protected $feature = 'errors';

    /**
     * Display a listing of the resource.
     *
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.error.index');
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
    public function store(ErrorRequest $request)
    {
        Error::create(MagicQuery(Error::columns(), $request, collect(null)));
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        //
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
    public function update(ErrorRequest $request, $id)
    {
        $error = Error::query()->where(['id' => $id])->first();
        $error->update(MagicQuery(Error::columns(), $request, collect($error)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function destroy($id)
    {
        $error = Error::query()->where(['id' => $id])->first();
        $error->forms()->detach();
        $error->delete();
        return checkBack("destroy");
    }


    public function listJson(Request $request)
    {
        $list = Error::Filter($request)->get();
        return success_true($list);
    }


    public function infoJson(Request $request)
    {
        $form = Error::where(['id' => $request->get('id')])->with(['forms'])->first();
        return success_true($form);
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Error::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Error::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'      => ($key + 1),
                    'name'    => $value->name,
                    'en_name' => $value->en_name,
                    'action'  => $this->showModalButton($value->id, "formErrorModal", 'errors.edit', null, 'ti-write') . $this->makeButton($value->id, 'errors', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
