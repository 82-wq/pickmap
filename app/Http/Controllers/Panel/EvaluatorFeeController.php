<?php

namespace App\Http\Controllers\Panel;

use App\Constants\EvaluatorFeeConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\EvaluatorFeeRequest;
use App\Models\EvaluatorFee;
use App\Models\EvaluatorFeeLog;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;


class
EvaluatorFeeController extends Controller
{
    protected $feature = 'evaluatorfee';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array|Application|Factory|View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        }
        else {
            return view('panel.evaluatorfee.index');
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
     * @param EvaluatorFeeRequest $request
     *
     * @return RedirectResponse
     */
    public function store(EvaluatorFeeRequest $request)
    {
        $payment_type = $request->payment_type;
        $EvaluatorFee = EvaluatorFee::create(MagicQuery(EvaluatorFee::columns(), $request, collect(null)));
        if ($payment_type == "Hourly") {
            $EvaluatorFee->hourly_price = $request->hourly_price;
        }
        if ($payment_type == "Fixed") {
            $EvaluatorFee->price = $request->price;
        }
        $EvaluatorFee->save();
        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show($id)
    {
        $evaluatorFee = EvaluatorFee::where(['id' => $id])->first();
        $isAuditAgent = in_array('auditAgent', Auth::User()->getRoleNames()->toArray()) ? true : false;
        return success_true(['data' => $evaluatorFee, 'isAuditAgent' => $isAuditAgent]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param EvaluatorFeeRequest $request
     * @param int                 $id
     *
     * @return Application|JsonResponse|RedirectResponse|Response|Redirector
     */
    public function update(EvaluatorFeeRequest $request, $id)
    {
        $type = $request->type;
        $evaluatorFee = EvaluatorFee::where(['id' => $id])->first();
        if ($type == 'depositRequest') {
            //درخواست واریز از طرف ارزیاب
            $evaluatorFee->update([
                'real_minutes'         => $request->real_minutes,
                'deposit_request_date' => Carbon::now(),
                'deposit_request_path' => null,
                'status'               => EvaluatorFeeConstant::STATUS_DepositRequest,
            ]);

        }
        elseif ($type == 'uploadDepositReceipt' && $request->hasFile('paid_and_receipt_path')) {
            //آپلود رسید واریز از طرف ادمین
            $url = $request->file('paid_and_receipt_path')->store('uploads/payment_receipt', ['disk' => 'uploads']);
            $evaluatorFee->update([
                'paid_and_receipt_date' => Carbon::now(),
                'paid_and_receipt_path' => $url,
                'status'                => EvaluatorFeeConstant::STATUS_PaidAndReceipt,
            ]);
        }

        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param EvaluatorFee $evaluatorFee
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector|int
     */
    public function destroy($id)
    {
        EvaluatorFeeLog::query()->where('evaluator_fee_id',$id)->delete();
        EvaluatorFee::query()->where('id',$id)->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = EvaluatorFee::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = EvaluatorFee::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->limit($a['limit'])->with([
            'auditAgent',
            'apply'
        ])->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {
                $data[] = [
                    'id'             => ($key + 1),
                    'audit_agent_id' => $value->auditAgent->full_name,
                    'user_id'        => $this->applyButton($value, $value->user->full_name, 'evaluatorfee'),
                    'visa_id'        => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'label_id'       => $this->makeFullLabelSpan($value->apply->label),
                    'payment_type'   => __($value->payment_type),
                    'payment_step'   => __($value->payment_step),
                    'price'          => $value->show_price,
                    'description'    => $this->makeTooltip($value->description, 30),
                    'status'         => $this->makeSpan($value->status),
                    'action'         => $this->showModalButton($value->id, "showEvaluatorModal", 'evaluatorfee.show') . $this->makeButton($value->id, 'evaluatorfee', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

}
