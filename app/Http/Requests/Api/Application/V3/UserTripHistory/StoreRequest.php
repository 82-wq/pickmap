<?php

namespace App\Http\Requests\Api\Application\V3\UserTripHistory;

use App\Constants\UserChangeConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
            'user_id'          => 'required|numeric|exists:users,id',
            'is_visa_needed'   => 'required|boolean',
            'country_id'       => 'required|max:127',
            'state_id'         => [
                'required_if:is_rejected,false',
                'exclude_if:is_rejected,true',
                Rule::exists('states', 'id')->where('country_id', $this->get('country_id'))
            ],
            'city_id'          => [
                'required_if:is_rejected,false',
                'exclude_if:is_rejected,true',
                Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))
            ],
            'enter_country_at' => 'nullable|date',
            'exit_country_at'  => 'nullable|date',
            'travel_reason'    => 'nullable|max:500',
            'families'         => 'nullable|exclude_if:is_rejected,true|max:1024',
        ];
    }

}
