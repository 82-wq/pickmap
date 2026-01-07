<?php

namespace App\Http\Requests\Api\Panel\V3\InstallmentBankCheque;


use App\Constants\InstallmentConstant;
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
//            'issued_user_id' => 'required|integer|exists:users,id',
            'cheque_number' => 'required|string|max:50',
            'status' => 'required|in:'.implode(',',InstallmentConstant::InstallmentChequesStatus),
            'due_date' => 'required|string|max:10',
            'receive_date' => 'required|string|max:10',
//            'receipt_date' => 'nullable|string|max:10',
            'status_date' => 'nullable|string|max:10',
            'amount' => 'required|integer',
            'description' => 'nullable|string|max:1000',
        ];

    }
}
