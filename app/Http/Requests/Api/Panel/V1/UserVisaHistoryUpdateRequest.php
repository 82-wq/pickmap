<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\UserVisaHistoryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserVisaHistoryUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id'      => $this->route('visa_history')
        ]);
    }

    public function rules()
    {

        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'id'               => [
                'required',
                Rule::exists('user_visa_histories', 'id')->where('user_id', $this->get('user_id'))
            ],
            'is_rejected'      => 'required|boolean',
            'visa_type'        => 'required|max:191',
            'country_id'       => 'nullable|exists:countries,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'get_at'           => 'nullable|date|exclude_if:is_rejected,1',
            'enter_country_at' => 'nullable|date|exclude_if:is_rejected,1',
            'exit_country_at'  => 'nullable|date|exclude_if:is_rejected,1',
            'travel_reason'    => 'nullable|max:500|exclude_if:is_rejected,1',
            'rejected_at'      => 'nullable|date|exclude_if:is_rejected,0',
            'reject_reason'    => 'nullable|max:500|exclude_if:is_rejected,0',
            'has_assessment'   => 'nullable|boolean',
            'families'         => 'nullable|exclude_if:is_rejected,1|max:1024',
        ];

    }
}
