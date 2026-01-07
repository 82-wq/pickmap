<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\InstallmentConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\Installment\UpdateRequest;
use App\Http\Requests\Api\Panel\V3\Installment\StoreRequest;
use App\Http\Resources\Panel\V3\BankAccountResource;
use App\Http\Resources\Panel\V3\InstallmentBankChequeResource;
use App\Http\Resources\Panel\V3\InstallmentCashResource;
use App\Http\Resources\Panel\V3\InstallmentDepositToBankResource;
use App\Http\Resources\Panel\V3\InstallmentResource;
use App\Models\BankAccount;
use App\Models\Installment;
use App\Models\InstallmentLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;


class InstallmentController extends Controller
{

    protected $feature = 'installments-v2';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function index(Request $request)
    {

        if($request->has('from_date_filter') && $request->has('to_date_filter')){
            $request->merge(
                [
                    'from_date_filter_miladi' => ConvertDateJalaliToMiladi($request->get('from_date_filter')),
                    'to_date_filter_miladi' => ConvertDateJalaliToMiladi($request->get('to_date_filter')),
                ]
            );
        }

        $installment = Installment::Filter($request);
        if (!empty($request->get('search'))) {
            $installment = Installment::WhereLike($request->get('search'));
        } elseif (!empty($request->get('national_code'))) {
            $nationalCode = $request->get('national_code');
            $installment = $installment->whereHas('user', function ($query) use ($nationalCode) {
                $query->where('national_code', 'LIKE', "%$nationalCode%");
            });
        }


        if(!empty($request->get('finance_status')) && $request->get('finance_status') == 1){
            $installment = $installment->whereNotNull('stopped_by_finance');
        }
        if(!empty($request->get('finance_status')) && $request->get('finance_status') == 0){
            $installment = $installment->whereNull('stopped_by_finance');
        }
        if(!empty($request->get('from_date_filter')) && !empty($request->get('to_date_filter'))){
            $installment = $installment->whereBetween('updated_at',[Carbon::parse($request->get('from_date_filter_miladi')),Carbon::parse($request->get('to_date_filter_miladi'))]);
        }
        $installment = $installment->with('user');
        $installment = $installment->withCount(['installmentDepositToBank', 'installmentBankCheque', 'installmentCash']);

        $installment = $installment->orderBy(
            $request->get('order_by', 'sort'),
            $request->get('order_by_value', 'ASC')
        );
        $installment = $installment->orderBy('updated_at','ASC');
        if($request->has('pagination')){
            $installment = $installment->paginate($request->get('limit', 10));
        }else{
            $installment = $installment->get();
        }

        return InstallmentResource::collection($installment);
    }

    public function show($id, Request $request)
    {
        $installment = Installment::query()->where(['id' => $id])->with(['visa', 'apply', 'user', 'installmentDepositToBank', 'installmentBankCheque', 'installmentCash'])->firstOrFail();
        $labels = InstallmentConstant::Labels;
        $labels_translate = $this->InstallmentConstantTranslate($labels);
        $Installment_price_unit_translate = $this->InstallmentPriceUnitTranslate();
        $InstallmentChequeStatus = $this->InstallmentChequeStatusTranslate();
        $installment_log = InstallmentLog::query()->where(['installment_id' => $id])->with(['creator'])->orderBy('created_at', 'DESC')->paginate($request->get('limit', 5));
        $bank_account = BankAccount::query()->where(['is_active' => 1])->orderBy('name', 'ASC')->get();
        $users_accountantAgent = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['accountantAgent']);
        })->orderBy('id', 'ASC')->get();
        $return = [
            'installment_cheque_status' => $InstallmentChequeStatus,
            'users_accountantAgent' => $users_accountantAgent,
            'installment' => $installment,
            'installment_status' => $installment->status_list,
            'labels' => $labels,
            'labels_translate' => $labels_translate,
            'installment_price_unit_translate' => $Installment_price_unit_translate,
            'installment_log' => $installment_log,
            'installmentCash' => !empty($installment->installmentCash) ? InstallmentCashResource::collection($installment->installmentCash) : null,
            'installmentBankCheque' => !empty($installment->installmentBankCheque) ? InstallmentBankChequeResource::collection($installment->installmentBankCheque) : null,
            'installmentDepositToBank' => !empty($installment->installmentDepositToBank) ? InstallmentDepositToBankResource::collection($installment->installmentDepositToBank) : null,
            'bank_account' => !empty($bank_account) ? BankAccountResource::collection($bank_account) : null,
        ];
        return success_true($return);
    }

    private function InstallmentConstantTranslate($data)
    {
        if (empty($data)) return null;
        $arr = [];
        foreach ($data as $key => $item) {
            array_push($arr, ['key' => $item, 'translate' => __($item)]);
        }
        return $arr;
    }

    private function InstallmentChequeStatusTranslate()
    {
        $arr = [];
        foreach (InstallmentConstant::InstallmentChequesStatus as $item) {
            array_push($arr, ['key' => $item, 'translate' => __($item)]);
        }
        return $arr;
    }

    private function InstallmentPriceUnitTranslate()
    {
        $arr = [];
        foreach (InstallmentConstant::InstallmentCashUnit as $key => $item) {
            array_push($arr, ['key' => $item, 'translate' => __($item)]);
        }
        return $arr;
    }

    public function store(StoreRequest $storeRequest)
    {
        //        $data = Invitation::create(MagicQuery(Invitation::columns(), collect($storeRequest->validated()), collect([])));
        //        $data->refresh();
        //        return success_true(new InvitationResource($data),__('created successfully'));
    }

    public function update($id, UpdateRequest $updateRequest)
    {
        $installment = Installment::query()->where(['id' => $id])->firstOrFail();
        if ($updateRequest->get('type') == 'updateLabel') {
            $installment->update(
                [
                    'label' => $updateRequest->get('label'),
                ]
            );
        } elseif ($updateRequest->get('type') == 'updateInstallment') {
            $installment->update(
                [
                    'description' => $updateRequest->get('description'),
                    'reminder_date' => $updateRequest->get('reminder_date')
                ]
            );
        }elseif ($updateRequest->get('type') == 'stopped_by_finance'){
            if($updateRequest->get('stopped_by_finance') && $updateRequest->get('stopped_by_finance') == 1){
                $installment->update(
                    [
                        'stopped_by_finance' => Carbon::now()->format('Y-m-d'),
                    ]
                );
            }else{
                $installment->update(
                    [
                        'stopped_by_finance' => NULL,
                    ]
                );
            }

        }

        $installment->refresh();
        return success_true(new InstallmentResource($installment), __('update successfully'));
    }

    public function destroy($id, Request $request)
    {
        $data = Installment::query()->where(['id' => $id])->first();
        $data->delete();
        InstallmentLog::query()->where(['installment_id' => $id])->delete();
        return success_true($data, __('delete successfully'));
    }

}
