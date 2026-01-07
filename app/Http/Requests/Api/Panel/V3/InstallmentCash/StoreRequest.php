<?php

namespace App\Http\Requests\Api\Panel\V3\InstallmentCash;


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
            'recipient_user_id' => 'required|integer|exists:users,id',
            'amount_unit_receive' => 'required|in:'.implode(',',InstallmentConstant::InstallmentCashUnit),
            'receive_jalali_date' => 'required|string|max:10',
            'receive_miladi_date' => 'required|string|max:10',
            'amount_dollar' => 'nullable|integer',
            'amount_dollar_aud' => 'nullable|integer',
            'amount_rial' => 'required|integer',
            'description' => 'nullable|string|max:1000',
        ];

    }
}
