<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\ApplySimpleResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentDepositToBankResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function with($request)
    {
        return [
            'status' => 'success',
            'message' => 'عملیات دریافت اطلاعات انجام شد',
        ];
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'installment_id' => $this->installment_id,
            'bank_account_id' => $this->bank_account_id,
            'date_of_deposit_jalali' => $this->date_of_deposit_jalali,
            'date_of_deposit' => $this->date_of_deposit,
            'show_date_of_deposit' => $this->show_date_of_deposit,
            'amount' => $this->amount,
            'amount_dollar' => $this->amount_dollar,
            'unit' => $this->unit,
            'description' => $this->description,
            'is_pose' => (boolean) $this->is_pose,
            'bank_account' => !empty($this->bankAccount) ? new BankAccountResource($this->bankAccount) : null,
        ];
    }
}
