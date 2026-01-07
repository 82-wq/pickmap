<?php

namespace App\Http\Requests\Api\Application\V3\UserVisaHistory;

use Illuminate\Foundation\Http\FormRequest;
use App\Constants\UserChangeConstant;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        $this->merge(['id' => $this->route('user_visa_history')]);

        if ($this->get('is_rejected')) {
            $this->merge([
                'state_id'         => null,
                'city_id'          => null,
                'get_at'           => null,
                'expired_at'           => null,
//                'enter_country_at' => null,
//                'exit_country_at'  => null,
//                'travel_reason'    => null,
//                'families'         => null,
            ]);
        }
        elseif (!$this->get('is_rejected')) {
            $this->merge([
                'rejected_at'   => null,
                'reject_reason' => null,
            ]);
        }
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
            'visa_type'        => 'required_if:is_rejected,true|max:191',
            'rejected_at'      => 'required_if:is_rejected,true|nullable|date',
            'reject_reason'    => 'required_if:is_rejected,true|nullable|max:500',
            'country_id' => 'nullable',
            'state_id' => 'nullable',
            'city_id' => 'nullable',
            'get_at'           => 'nullable|date',
            'expired_at'       => 'nullable|date',
            'has_assessment'   => 'nullable|boolean',
        ];
    }
}
