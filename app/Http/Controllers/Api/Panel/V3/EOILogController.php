<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pkg\UploadFileController;
use App\Http\Requests\Api\Panel\V3\EOILogs\StoreRequest;
use App\Http\Resources\Panel\V3\EOIResource;
use App\Models\EOI;
use App\Models\EOILog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EOILogController extends Controller
{

    protected $feature = 'eoi';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
//        $data = EOILog::Filter($request);
//        $data = $data->orderBy($request->get('order_by', 'id'), $request->get('order_by_value', 'DESC'));
//        if ($request->get('list')) {
//            $data = $data->get();
//        } else {
//            $data = $data->paginate($request->get('limit', 10));
//        }
//
//        return EOIResource::collection($data);
    }


    public function store(StoreRequest $request)
    {

        $data = new EOILog;
        $data->eoi_id = $request->get('eoi_id');
        $data->operator_id = $request->get('operator_id');
        $data->last_update = $request->get('last_update');

        $eoi_file = UploadFileController::upload($request->file('eoi_file'));
        $data->eoi_file = $eoi_file ? $eoi_file['url'] : null;

        $eoi_point_file = UploadFileController::upload($request->file('eoi_point_file'));
        $data->eoi_point_file = $eoi_point_file ? $eoi_point_file['url'] : null;

        EOI::where(['id'=>$request->get('eoi_id')])->update(['updated_at' => Carbon::now()]);

        $data->save();
        return success_true(true, __('created successfully'));
    }


    public function destroy($id)
    {
        EOILog::where(['id' => $id])->first()->delete();
        return success_true(true, __("Delete Successfully"));
    }

}
