<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\OldActionStudentVisa;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class OldActionStudentVisaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function store(Request $request)
    {
        OldActionStudentVisa::create(MagicQuery(OldActionStudentVisa::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = OldActionStudentVisa::query()->where('id',$id)->with(['country','user','apply','visa'])->first();
        return success_true($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $oldActStuVisa =  OldActionStudentVisa::query()->where('id',$id)->first();
        $oldActStuVisa->update(MagicQuery(OldActionStudentVisa::columns(), $request, collect($oldActStuVisa)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        OldActionStudentVisa::query()->where('id',$id)->delete();
        return checkBack("delete");
    }


    public function dataTable(Request $request)
    {
        $q = OldActionStudentVisa::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = OldActionStudentVisa::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with(['user'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id' => ($key + 1),
                    'country_id' => $value->country->name,
                    'institute' => $value->institute,
                    'course' => $value->course,
                    'application_registration_date' => $value->show_application_registration_date,
                    'date_of_receiving_the_result' => $value->show_date_of_receiving_the_result,
                    'action' => $this->makeButton($value->id, 'old-action-student-visa', ['destroy']) .
                        $this->showModalButton($value->id, 'oldActionStudentVisaModal', 'old-action-student-visa.edit', null, 'ti-write ')
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
