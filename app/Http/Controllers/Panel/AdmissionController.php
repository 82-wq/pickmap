<?php

namespace App\Http\Controllers\Panel;

use App\Constants\AdmissionConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\AdmissionStoreRequest;
use App\Models\Admission;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class AdmissionController extends Controller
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
     * @param \Illuminate\Http\Request $request
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function store(AdmissionStoreRequest $request)
    {
        if (!(int)$request->campus_id)
            return Response()->json(['type' => 'error', 'message' => 'مقدار دانشکده اجباری است']);
        $request->merge([
//            'offer_status' => 'in_processing',
            'follow_up_status'=>AdmissionConstant::FOLLOW_UP_STATUS_NOT_TRACKED,
            'followup_status'=> 'Awaiting action',
        ]);
        Admission::create(MagicQuery(Admission::columns(), $request, collect(null)))->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Admission::query()->where('id', $id)->with(['country', 'user', 'apply', 'visa', 'institute', 'campus:id,name'])->first();
        $data->pure_institute = $data->getOriginal('institute');
        return success_true($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!(int)$request->campus_id)
            return Response()->json(['message' => 'مقدار دانشکده اجباری است'], 422);

        $oldActStuVisa = Admission::query()->where('id', $id)->first();
        $oldActStuVisa->update(MagicQuery(Admission::columns(), $request, collect($oldActStuVisa)));
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Admission::query()->where('id', $id)->first()->delete();
        return checkBack("delete");
    }


    public function dataTable(Request $request)
    {
        $data = Admission::Filter($request);
        if (!empty($request->search['value'])) {
            $data = Admission::WhereLike($request->search['value']);
        }
        $total = $data->count();
        $data = $data->with(['user', 'admissionFor', 'officer', 'institute'])->get();


        return ['recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }


    function changeFollowUpStatus(Request $request)
    {
        $id = $request->get('id');
//        $status = $request->get('end_data');
        Admission::query()->where(['id' => $id])->update(['end_date' => Carbon::now()]);
        return success_true(true);
    }

}
