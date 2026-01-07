<?php

namespace App\Http\Requests\Api\Panel\V3\InstallmentDepositToBank;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use App\Constants\InstallmentConstant;
use App\Constants\InvitationsConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use PHPUnit\TextUI\XmlConfiguration\Constant;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation() {
        $this->merge(['unit'=>'RIAL']);
    }

    public function rules()
    {

        return [
            'id' => 'required|integer|exists:installment_deposit_to_banks,id',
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
