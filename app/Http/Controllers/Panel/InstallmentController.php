<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InstallmentRequest;
use App\Models\Category;
use App\Models\Installment;
use App\Models\InstallmentLabels;
use App\Models\InstallmentLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class InstallmentController extends Controller
{

    protected $feature = 'installments';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->dataTable($request);
        } else {
            return view('panel.installment.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('panel.installment.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param InstallmentRequest $request
     *
     * @return Response
     */
    public function store(InstallmentRequest $request)
    {
        if ($request->has('category_id')){
            if(in_array($request->get('category_id'),[5,6,7,8,9,148,149,150,151,152,153,154,155,156])){
                $category = Category::query()->where(['id' => $request->get('category_id')])->first();
                $user = User::query()->where(['id' => $request->get('user_id')])->first();
                $visa_id = $request->get('visa_id');
                $deposit_id = '1'.($visa_id < 10 ? '0'.$visa_id : $visa_id) . ($category ? $category->symbol : '') . ($user ? $user->national_code : '');
                $request->merge(['deposit_id' => $deposit_id]);
            }
            Installment::create(MagicQuery(Installment::columns(), $request, collect(null)))->save();
        }

        //check updatade or add in installment label
        if ($request->has('payment_step') && $request->get('payment_step')) {
            if (!InstallmentLabels::query()->where(['title' => $request->get('payment_step')])->exists()) {
                InstallmentLabels::query()->insert(['title' => $request->get('payment_step')]);
            }
        }
        if ($request->has('invoice_step') && $request->get('invoice_step')) {
            if (!InstallmentLabels::query()->where(['title' => $request->get('invoice_step')])->exists()) {
                InstallmentLabels::query()->insert(['title' => $request->get('invoice_step')]);
            }
        }

        return checkBack("store");
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $installment = Installment::where('id', $id)->with('user')->first();
        return success_true($installment);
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
        $installment = Installment::where('id', $id)->first();
        return view('panel.installment.form', ['installment' => $installment]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param InstallmentRequest $request
     * @param Installment $installment
     *
     * @return Response
     */
    public function update(InstallmentRequest $request, Installment $installment)
    {
        if ($request->has('category_id')){
            if(in_array($request->get('category_id'),[5,6,7,8,9,148,149,150,151,152,153,154,155,156])){
                $category = Category::query()->where(['id' => $request->get('category_id')])->first();
                $user = User::query()->where(['id' => $request->get('user_id')])->first();
                $visa_id = $request->get('visa_id');
                $deposit_id = '1' . ($visa_id < 10 ? '0'.$visa_id : $visa_id) . ($category ? $category->symbol : '') . ($user ? $user->national_code : '');
                $request->merge(['deposit_id' => $deposit_id]);
            }

        }

        $installment->update(MagicQuery(Installment::columns(), $request, collect($installment)));

        if ($request->has('payment_step') && $request->get('payment_step')) {
            if (!InstallmentLabels::query()->where(['title' => $request->get('payment_step')])->exists()) {
                InstallmentLabels::query()->insert(['title' => $request->get('payment_step')]);
            }
        }
        if ($request->has('invoice_step') && $request->get('invoice_step')) {
            if (!InstallmentLabels::query()->where(['title' => $request->get('invoice_step')])->exists()) {
                InstallmentLabels::query()->insert(['title' => $request->get('invoice_step')]);
            }
        }
        return checkBack("update");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Installment $installment
     *
     * @return Response
     */
    public function destroy(Installment $installment)
    {
        InstallmentLog::query()->where(['installment_id' => $installment->id])->delete();
        $installment = Installment::where('id', $installment->id)->first()->delete();
        return checkBack("destroy");
    }


    /**
     * @param $request
     *
     * @return array
     */
    public function dataTable($request)
    {
        $q = Installment::Filter($request);
        $a = collect(AjaxParam($request));
        if (!empty($request->search['value'])) {
            $q = Installment::WhereLike($request->search['value']);
        }
        $total = $q->count();
        $all = $q->offset($a['start'])->with('user')->limit($a['limit'])
            ->orderBy($request->get('order_by', 'sort'), $request->get('order_by_value', 'ASC'))
            ->orderBy($a['order'], $a['dir'])->get();
        $data = array();
        if ($all) {
            foreach ($all as $key => $value) {

                //                $price = $value->gst_percentage > 0
                //                    ? number_format($value->show_price_with_gst_percent) . __($value->unit) . " (". $value->show_price ." + %" .$value->gst_percentage .")"
                //                    : $value->show_price;
                $data[] = [
                    'id' => ($key + 1),
                    'category_type' => $this->makeSpan($value->category_type),
                    'category_type_text' => $value->category_type,
                    'user_id' => $this->applyButton($value, $value->user->full_name, 'installment'),
                    'visa_id' => $this->visaButton($value->visa->id, $value->visa->full_en_name),
                    'title' => $value->full_name,
                    'price' => $value->show_full_price . ' ' . __($value->unit),
                    'gst_percentage' => $value->gst_percentage . '%',
                    'sure_charge' => $value->sure_charge . '%',
                    'payment_step' => $value->payment_step,
                    'invoice_step' => $value->invoice_step,
                    'received_on_whatsapp' => $this->generateSpanIcon($value->received_on_whatsapp),
                    'status' => $this->makeSpan($value->status),
                    'action' => $this->showModalButton($value->id, "showInstallmentModal", 'installments.show') . $this->showModalButton($value->id, "editInstallmentModal", 'installments.edit', null, 'ti-write') . $this->makeButton($value->id, 'installments', ['destroy'])
                ];
            }
        }
        return ['draw' => $a['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $data];
    }

    private function generateSpanIcon($data)
    {
        $span = '';
        if ($data == 1 || $data === true) {
            $span = '<span><i class="fas fa-check-circle text-success"></i></span>';
        } else {
            //            $span = '<span><img src="/assets/panel/images/close-icon.png" alt=""></span>';
            $span = '';
        }
        return $span;
    }
}
