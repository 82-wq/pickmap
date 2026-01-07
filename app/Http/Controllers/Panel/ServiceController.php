<?php

namespace App\Http\Controllers\Panel;

use App\Http\Requests\Panel\ServiceRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Str;


class ServiceController extends Controller
{
    protected $feature = 'services';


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
            return view('panel.service.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('panel.service.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ServiceRequest $request
     * @return Response
     */
    public function store(ServiceRequest $request)
    {
        Service::create(MagicQuery(Service::columns(), $request, collect(null)))->save();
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
        $service = Service::where('id', $id)->first();
        return view('panel.service.form', ['service' => $service]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ServiceRequest $request
     * @param Service        $service
     * @return Response
     */
    public function update(ServiceRequest $request, Service $service)
    {
        $service->update(MagicQuery(Service::columns(), $request, collect($service)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Service $service
     *
     * @return Response
     */
    public function destroy(Service $service)
    {
        $service->delete();
        return checkBack("destroy");
    }


    public function dataTable($request)
    {
        $q = Service::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Service::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'     => ($key + 1),
                    'name'   => $value->name,
                    'price'  => preDollar(number_format($value->price)),
                    'unit'   => __($value->unit),
                    'amount' => $value->amount,
                    'link'   => '<p title="'. $value->link .'">'. Str::limit($value->link, 40) .' </p>',
                    'description'   => '<p title="'. $value->description .'">'. Str::limit($value->description, 40) .' </p>',
                    'action' => $this->makeButton($value->id, 'services', ['edit', 'destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }
}
