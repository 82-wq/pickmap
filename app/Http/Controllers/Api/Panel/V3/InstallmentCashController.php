<?php

namespace App\Http\Controllers\Api\Panel\V3;

use App\Constants\InstallmentConstant;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Panel\V3\InstallmentCash\UpdateRequest;
use App\Http\Requests\Api\Panel\V3\InstallmentCash\StoreRequest;
use App\Http\Resources\Panel\V3\BankAccountResource;
use App\Http\Resources\Panel\V3\InstallmentBankChequeResource;
use App\Http\Resources\Panel\V3\InstallmentCashResource;
use App\Http\Resources\Panel\V3\InstallmentDepositToBankResource;
use App\Http\Resources\Panel\V3\InstallmentResource;
use App\Models\BankAccount;
use App\Models\Installment;
use App\Models\InstallmentBankCheque;
use App\Models\InstallmentCash;
use App\Models\InstallmentDepositToBank;
use App\Models\InstallmentLog;
use Illuminate\Http\Request;


class InstallmentCashController extends Controller
{

    protected $feature = 'installments-v2';

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        parent::__construct();
    }

    public function store(StoreRequest $storeRequest)
    {
        $data = InstallmentCash::create(MagicQuery(InstallmentCash::columns(), collect($storeRequest->validated()), collect([])));
        $data->refresh();
        return success_true(new InstallmentCashResource($data), __('created successfully'));
    }

    public function update($id, UpdateRequest $updateRequest)
    {
        $data = InstallmentCash::query()->where(['id'=>$id])->firstOrFail();
        $data->update(MagicQuery(InstallmentCash::columns(), collect($updateRequest->validated()), collect([$updateRequest])));
        $data->refresh();
        return success_true(new InstallmentCashResource($data), __('update successfully'));
    }

    public function destroy($id, Request $request)
    {
        $delete = InstallmentCash::query()->where(['id' => $id])->first()->delete();
        return success_true($delete);
    }

}
