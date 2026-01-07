<?php

namespace App\Http\Requests\Api\Panel\V3\Installment;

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

    protected function prepareForValidation() {}

    public function rules()
    {

        return [
            'id' => 'required|integer|exists:installments,id',
//            'user_id' => 'required|integer|exists:users,id',
//            'apply_id' => 'required|integer|exists:applies,id',
//            'visa_id' => 'required|integer|exists:visas,id',
//            'category_id' => 'nullable|integer|exists:categories,id',
//            'title' => 'required|string',
//            'unit' => 'nullable|in:'.implode(',',InstallmentConstant::Units),
//            'price' => 'required|integer',
            'description' => 'nullable|string',
//            'gst_percentage' => 'nullable|integer',
//            'payment_step' => 'nullable|string',
//            'invoice_step' => 'nullable|string',
//            'status ' => 'nullable|in:' . implode(',', InstallmentConstant::Status),
            'label ' => 'nullable|in:' . implode(',', InstallmentConstant::Labels),
            'reminder_date' => 'nullable|date',
//            'sort' => 'nullable|int',
            'type' => 'nullable',
        ];

    }
}
