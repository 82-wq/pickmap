<?php

namespace App\Http\Requests\Api\Panel\V3\InstallmentDepositToBank;


use App\Constants\InvitationsConstant;
use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {

    }

    public function rules()
    {

        return [
            'installment_id' => 'required|integer|exists:installments,id',
            'bank_account_id' => 'required|integer|exists:bank_accounts,id',
            'date_of_deposit_jalali' => 'required|string|max:10',
            'date_of_deposit' => 'nullable|date',
            'amount' => 'nullable|integer',
            'is_pose' => 'nullable',
            'amount_dollar' => 'nullable|numeric',
            'description' => 'nullable|string|max:1000',
        ];

    }
}
