<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\UserVisaHistoryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserVisaHistoryStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
        ]);
    }

    public function rules()
    {


        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'is_rejected'      => 'required|boolean',
            'visa_type'        => 'required|max:191',
            'country_id'       => 'nullable|exists:countries,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'get_at'           => 'nullable|date',
            'enter_country_at' => 'nullable|date',
            'exit_country_at'  => 'nullable|date',
            'travel_reason'    => 'nullable|max:500',
            'rejected_at'      => 'nullable|date',
            'reject_reason'    => 'nullable|max:500',
            'has_assessment'   => 'nullable|boolean',
            'families'         => 'nullable|exclude_if:is_rejected,1|max:1024',
        ];

    }
}
