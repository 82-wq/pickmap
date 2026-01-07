<?php

namespace App\Http\Controllers\Panel\V2;

use App\Exports\AddmissionReportExport;
use App\Exports\InstallmentsReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InstallmentRequest;
use App\Models\BankAccount;
use App\Models\Installment;
use App\Models\InstallmentBankCheque;
use App\Models\InstallmentCash;
use App\Models\InstallmentDepositToBank;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Morilog\Jalali\Jalalian;


class InstallmentReportController extends Controller
{

    protected $feature = 'installments-v2';


    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request)
    {
        $users_accountantAgent = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['accountantAgent']);
        })->orderBy('id', 'ASC')->get();
        $bank_account = BankAccount::query()->where(['is_active' => 1])->orderBy('name', 'ASC')->get();

//        if($request->has('export') && $request->get('export') == 'excel'){
//            $time = Carbon::now()->setTimezone("Asia/Tehran")->format('Y-m-d-H-i-s');
//            $name = 'installments-report__'.$time.'.xlsx';
//            return Excel::download(new InstallmentsReportExport($request), $name);
//        }

        return view('panel.installmentReport.index', [
            'users_accountantAgent' => $users_accountantAgent,
            'bank_account' => $bank_account,
        ]);
    }

    public function store(Request $request)
    {
        $from_date_gregorian = Carbon::parse(Jalalian::fromFormat('Y-m-d', $request->from_date)->toCarbon()->format('Y-m-d'))->format('Y/m/d');
        $to_date_gregorian = Carbon::parse(Jalalian::fromFormat('Y-m-d', $request->to_date)->toCarbon()->format('Y-m-d'))->format('Y/m/d');

        $request->merge(
            [
                'from_date' => str_replace('-', '/', $request->from_date),
                'to_date' => str_replace('-', '/', $request->to_date),
                'from_date_gregorian' => $from_date_gregorian,
                'to_date_gregorian' => $to_date_gregorian,
            ]
        );


        $pay_type = $request->pay_type;
        $result = null;
        if ($pay_type == "DepositToBank") {
            $result = $this->DepositToBankList($request);
        } elseif ($pay_type == "BankCheque") {
            $result = $this->BankChequeList($request);
        } elseif ($pay_type == "Cash") {
            $result = $this->CashList($request);
        }
        return success_true($result);
    }


    private function DepositToBankList($request)
    {
        $installments = InstallmentDepositToBank::query();
        $installments = $installments->whereBetween('date_of_deposit', [$request->from_date_gregorian, $request->to_date_gregorian]);
        if ($request->has('bank_account_id') && !empty($request->get('bank_account_id'))) {
            $installments = $installments->where('bank_account_id', $request->bank_account_id);
        }
        if ($request->has('user_id') && !empty($request->get('user_id'))) {
            $installments = $installments->whereHas('installment', function ($q) use ($request) {
                $q->where(['user_id' => $request->user_id]);
            });
        }
        if ($request->has('visa_id') && !empty($request->get('visa_id'))) {
            $installments = $installments->whereHas('installment', function ($q) use ($request) {
                $q->where(['visa_id' => $request->visa_id]);
            });
        }
        if ($request->has('is_pose') && !empty($request->get('is_pose'))) {
            $installments = $installments->where('is_pose', $request->is_pose);
        }

        $installments = $installments->with(
            [
                'installment' => function ($q) {
                    $q->with(['user']);
                }
            ]
        );
        $AllInstallments = $installments->orderBy('date_of_deposit', 'ASC')->get();

        $arr = [];
        if (!empty($AllInstallments)) {
            $amount_rial = 0;
            $amount_dollar = 0;
            $amount_dollar_aud = 0;
            foreach ($AllInstallments as $installment) {
                if (!empty($installment->amount))
                    $amount_rial = $amount_rial + $installment->amount;
                if (!empty($installment->amount_dollar))
                    $amount_dollar = $amount_dollar + $installment->amount_dollar;
            }
            $arr = ['rial' => $amount_rial, 'dollar' => $amount_dollar, 'dollar_aud' => $amount_dollar_aud];
        }
        $return = [
            'list' => $AllInstallments,
            'summery' => $arr,
        ];;
        return $return;
    }


    private function BankChequeList($request)
    {
        $installments = InstallmentBankCheque::query();
        $installments = $installments->whereBetween('receipt_date', [$request->from_date, $request->to_date]);
        if ($request->has('bank_account_id') && !empty($request->get('bank_account_id'))) {
            $installments = $installments->where('bank_account_id', $request->bank_account_id);
        }
        if ($request->has('issued_user_id') && !empty($request->get('issued_user_id'))) {
            $installments = $installments->where('issued_user_id', $request->issued_user_id);
        }
        if ($request->has('status') && !empty($request->get('status'))) {
            $installments = $installments->where('status', (string)$request->get('status'));
        }
        if ($request->has('user_id') && !empty($request->get('user_id'))) {
            $installments = $installments->whereHas('installment', function ($q) use ($request) {
                $q->where(['user_id' => $request->user_id]);
            });
        }
        if ($request->has('visa_id') && !empty($request->get('visa_id'))) {
            $installments = $installments->whereHas('installment', function ($q) use ($request) {
                $q->where(['visa_id' => $request->visa_id]);
            });
        }
        $installments = $installments->with(
            [
                'installment' => function ($q) {
                    $q->with(['user']);
                }
            ]
        );
        $AllInstallments = $installments->orderBy('receipt_date', 'ASC')->get();
        $arr = [];
        if (!empty($AllInstallments)) {
            $amount_rial = 0;
            $amount_dollar = 0;
            $amount_dollar_aud = 0;
            foreach ($AllInstallments as $installment) {
                if (!empty($installment->amount))
                    $amount_rial = $amount_rial + $installment->amount;

            }
            $arr = ['rial' => $amount_rial, 'dollar' => $amount_dollar, 'dollar_aud' => $amount_dollar_aud];
        }
        $return = [
            'list' => $AllInstallments,
            'summery' => $arr,
        ];;
        return $return;
    }


    private function CashList($request)
    {
        $installments = InstallmentCash::query();
        $installments = $installments->whereBetween('receive_miladi_date', [$request->from_date_gregorian, $request->to_date_gregorian]);
        if ($request->has('recipient_user_id') && !empty($request->get('recipient_user_id'))) {
            $installments = $installments->where('recipient_user_id', $request->recipient_user_id);
        }
        if ($request->has('amount_unit_receive') && !empty($request->get('amount_unit_receive'))) {
            $installments = $installments->where('amount_unit_receive', $request->amount_unit_receive);
        }
        if ($request->has('user_id') && !empty($request->get('user_id'))) {
            $installments = $installments->whereHas('installment', function ($q) use ($request) {
                $q->where(['user_id' => $request->user_id]);
            });
        }
        if ($request->has('visa_id') && !empty($request->get('visa_id'))) {
            $installments = $installments->whereHas('installment', function ($q) use ($request) {
                $q->where(['visa_id' => $request->visa_id]);
            });
        }
        $installments = $installments->with(
            [
                'installment' => function ($q) {
                    $q->with(['user']);
                }
            ]
        );
        $AllInstallments = $installments->orderBy('receive_miladi_date', 'ASC')->get();
        $arr = [];
        if (!empty($AllInstallments)) {
            $amount_rial = 0;
            $amount_dollar = 0;
            $amount_dollar_aud = 0;
            foreach ($AllInstallments as $installment) {
                if (!empty($installment->amount_rial))
                    $amount_rial = $amount_rial + $installment->amount_rial;
                if (!empty($installment->amount_dollar))
                    $amount_dollar = $amount_dollar + $installment->amount_dollar;
                if (!empty($installment->amount_dollar_aud))
                    $amount_dollar_aud = $amount_dollar_aud + $installment->amount_dollar_aud;

            }
            $arr = ['rial' => $amount_rial, 'dollar' => $amount_dollar, 'dollar_aud' => $amount_dollar_aud];
        }
        $return = [
            'list' => $AllInstallments,
            'summery' => $arr,
        ];;
        return $return;
    }

    public function storeOld(Request $request)
    {
        $from_date_gregorian = Carbon::parse(Jalalian::fromFormat('Y-m-d', $request->from_date)->toCarbon()->format('Y-m-d'))->format('Y/m/d');
        $to_date_gregorian = Carbon::parse(Jalalian::fromFormat('Y-m-d', $request->to_date)->toCarbon()->format('Y-m-d'))->format('Y/m/d');

        $request->merge(
            [
                'from_date' => str_replace('-', '/', $request->from_date),
                'to_date' => str_replace('-', '/', $request->to_date),
                'from_date_gregorian' => $from_date_gregorian,
                'to_date_gregorian' => $to_date_gregorian,
            ]
        );


        $pay_type = $request->pay_type;
        $installments = new Installment;
        if ($request->has('user_id') && !empty($request->get('user_id'))) {
            $installments = $installments->where('user_id', $request->user_id);
        }

        if ($pay_type == "DepositToBank") {
            $installments = $installments->whereHas('installmentDepositToBank', function ($q) use ($request) {
                if ($request->has('bank_account_id') && !empty($request->get('bank_account_id'))) {
                    $q->where('bank_account_id', $request->bank_account_id);
                }
                $q->whereBetween('installment_deposit_to_banks.date_of_deposit', [$request->from_date_gregorian, $request->to_date_gregorian]);
            });
        } elseif ($pay_type == "BankCheque") {
            $installments = $installments->whereHas('installmentBankCheque', function ($q) use ($request) {
                if ($request->has('issued_user_id') && !empty($request->get('issued_user_id'))) {
                    $q->where('issued_user_id', $request->issued_user_id);
                }
                if ($request->has('bank_account_id') && !empty($request->get('bank_account_id'))) {
                    $q->where('bank_account_id', $request->bank_account_id);
                }
                if ($request->has('status') && !empty($request->get('status'))) {
                    $q->where('status', (string)$request->get('status'));
                }
                $q->whereBetween('receipt_date', [$request->from_date, $request->to_date]);
            });
        } elseif ($pay_type == "Cash") {
            $installments = $installments->whereHas('installmentCash', function ($q) use ($request) {
                if ($request->has('recipient_user_id') && !empty($request->get('recipient_user_id'))) {
                    $q->where('recipient_user_id', $request->recipient_user_id);
                }
                if ($request->has('amount_unit_receive') && !empty($request->get('amount_unit_receive'))) {
                    $q->where('amount_unit_receive', $request->amount_unit_receive);
                }
                $q->whereBetween('receive_miladi_date', [$request->from_date_gregorian, $request->to_date_gregorian]);
            });
        }

        $installments = $installments->with(['user']);
        $AllInstallments = $installments->get();
        $arr = [];

        if ($pay_type == "DepositToBank") {
            if (!empty($AllInstallments)) {
                $amount_rial = 0;
                $amount_dollar = 0;
                $amount_dollar_aud = 0;
                foreach ($AllInstallments as $installment) {
                    if (!empty($installment->installmentDepositToBank)) {
                        foreach ($installment->installmentDepositToBank as $depositToBank) {

                            if (!empty($depositToBank->amount))
                                $amount_rial = $amount_rial + $depositToBank->amount;
                            if (!empty($depositToBank->amount_dollar))
                                $amount_dollar = $amount_dollar + $depositToBank->amount_dollar;
                        }
                    }
                }
                $arr = ['rial' => $amount_rial, 'dollar' => $amount_dollar, 'dollar_aud' => $amount_dollar_aud];
            }
        } elseif ($pay_type == "BankCheque") {
            if (!empty($AllInstallments)) {
                $amount_rial = 0;
                $amount_dollar = 0;
                $amount_dollar_aud = 0;
                foreach ($AllInstallments as $installment) {
                    if (!empty($installment->installmentBankCheque)) {
                        foreach ($installment->installmentBankCheque as $bankCheque) {

                            if (!empty($bankCheque->amount))
                                $amount_rial = $amount_rial + $bankCheque->amount;
                        }
                    }
                }
                $arr = ['rial' => $amount_rial, 'dollar' => $amount_dollar, 'dollar_aud' => $amount_dollar_aud];
            }
        } elseif ($pay_type == "Cash") {
            if (!empty($AllInstallments)) {
                $amount_rial = 0;
                $amount_dollar = 0;
                $amount_dollar_aud = 0;
                foreach ($AllInstallments as $installment) {
                    if (!empty($installment->installmentCash)) {
                        foreach ($installment->installmentCash as $cash) {

                            if (!empty($cash->amount_rial))
                                $amount_rial = $amount_rial + $cash->amount_rial;
                            if (!empty($cash->amount_dollar))
                                $amount_dollar = $amount_dollar + $cash->amount_dollar;
                            if (!empty($cash->amount_dollar_aud))
                                $amount_dollar_aud = $amount_dollar_aud + $cash->amount_dollar_aud;
                        }
                    }
                }
                $arr = ['rial' => $amount_rial, 'dollar' => $amount_dollar, 'dollar_aud' => $amount_dollar_aud];
            }
        }
        $return = [
            'list' => $AllInstallments,
            'summery' => $arr,
            'request' => $request->all(),
        ];
        return success_true($return);
    }
}
