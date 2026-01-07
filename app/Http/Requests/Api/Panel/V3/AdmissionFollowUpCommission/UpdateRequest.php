<?php

namespace App\Http\Requests\Api\Panel\V3\AdmissionFollowUpCommission;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use App\Http\Requests\BaseRequest;
use Carbon\Carbon;

class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
    }

    public function rules()
    {
        return [
            'id' => 'required|numeric|exists:admission_follow_up_commission,id',
            'admission_id' => 'required|numeric|exists:admission,id',
            'commission_number' => 'nullable|string|max:50',
            'send_receipt_by' => 'nullable|string|max:50',
            'price' => 'nullable|numeric',
            'date' => 'nullable|date',
            'transaction_number' => 'nullable|string|max:50',
        ];
    }
}
