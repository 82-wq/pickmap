<?php

namespace App\Http\Resources\Panel\V3;

use App\Http\Resources\Panel\V1\ApplyResource;
use App\Http\Resources\Panel\V1\ApplySimpleResource;
use App\Http\Resources\Panel\V1\UserSimpleResource;
use App\Http\Resources\Panel\V1\VisaSimpleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class InstallmentBankChequeResource extends JsonResource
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
//            'issued_user_id' => $this->issued_user_id,
//            'issued_user' => !empty($this->issuedUser) ? new UserSimpleResource($this->issuedUser) : null,
            'cheque_number' => $this->cheque_number ?: '',
            'due_date' => $this->due_date ?: '',
            'receive_date' => $this->receive_date ?: '',
//            'receipt_date' => $this->receipt_date ?: '',
            'status_date' => $this->status_date ?: '',
            'amount' => $this->amount ?: '',
            'description' => $this->description ?: '',
            'status' => $this->status ?: '',
            'status_translation' => $this->status ? __($this->status) : '',
            'bank_account' => !empty($this->bankAccount) ? new BankAccountResource($this->bankAccount) : null,
        ];
    }
}
