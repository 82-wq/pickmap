<?php

namespace App\Http\Controllers\Panel;

use App\Constants\EvaluatorFeeConstant;
use App\Http\Controllers\Controller;
use App\Models\EvaluatorFee;
use App\Models\EvaluatorFeeLog;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class EvaluatorFeeLogController extends Controller
{

    protected $feature = 'evaluatorfeelogs';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        return $this->dataTable($request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector|int
     */
    public function store(Request $request)
    {
        $type = $request->type;
        $status = $request->status;
        $evaluatorFeeId = $request->evaluator_fee_id;
        $evaluatorFee =  EvaluatorFee::where(['id'=>$evaluatorFeeId])->first();
        $work_time_minutes = $evaluatorFee->work_time_minutes;

        //save log and upload file
        $evaluatorFeeLog = EvaluatorFeeLog::query()->create(MagicQuery(EvaluatorFeeLog::columns(), $request, collect(null)));
        if ($request->hasFile('payment_receipt')) {
            $url = $request->file('payment_receipt')->store('uploads/payment_receipt', ['disk' => 'uploads']);
            $evaluatorFeeLog->link = $url;
        }

        //check type to save in  evaluatorFee table
        if($type == "depositRequest"){
            //درخواست واریز از طرف ارزیاب و ارسال فایل
            $evaluatorFee->update([
                'work_time_minutes' => $request->work_time_minutes,
                'status' => EvaluatorFeeConstant::STATUS_DepositRequest,
            ]);
            $evaluatorFeeLog->date  = Carbon::now();
            $evaluatorFeeLog->status  = EvaluatorFeeConstant::STATUS_DepositRequest;

        }elseif ($type == "changeStatus"){
            // تغییر status از طرف ادمین
            if($status == EvaluatorFeeConstant::STATUS_DifficultyPaying){
                $work_time_minutes = 0;
            }
            $evaluatorFee->update([
                'work_time_minutes' => $work_time_minutes,
                'status' =>  $request->status,
            ]);
        }

        $evaluatorFeeLog->save();

        return checkBack("store");
    }




    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = EvaluatorFeeLog::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = EvaluatorFeeLog::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with('creator')->limit($a['limit'])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'          => ($key + 1),
                    'status'      => $this->makeSpan($value->status),
                    'date'        => $value->show_date,
                    'description' => $value->description,
                    'link'        => $this->linkButton($value->url),
                    'creator_id'  => $value->creator->full_name,
                    'created_at'  => $value->show_created_at,
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
