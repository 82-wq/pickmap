<?php

namespace App\Http\Requests\Api\Panel\V1\BusinessStartOperating;

use App\Constants\BusinessInformationConstant;
use Illuminate\Foundation\Http\FormRequest;

class BusinessStartOperatingUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules()
    {
        return [
            'business_information_id' => 'required|exists:business_information,id',
            'business_start_operating' => 'nullable|date',
            'settlement_date' => 'nullable|date',
            'have_registration_name' => 'nullable|integer',
            'first_sale_date' => 'nullable|date',
            'proposed_starting_date_of_the_first_year' => 'nullable|date',
            'starting_the_first_year_of_business_date' => 'nullable|date',
            'starting_the_second_year_of_business_date' => 'nullable|date',
            'company_name' => 'nullable|string',
            'business_activity' => 'nullable|string',
            'description' => 'nullable|string',
        ];
    }
}
