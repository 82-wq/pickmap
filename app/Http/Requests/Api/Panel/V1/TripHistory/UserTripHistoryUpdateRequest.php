<?php

namespace App\Http\Requests\Api\Panel\V1\TripHistory;

use App\Constants\UserVisaHistoryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserTripHistoryUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user')
        ]);
    }

    public function rules()
    {

        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'id'               => [
                'required',
                Rule::exists('trips_history', 'id')->where('user_id', $this->get('user_id'))
            ],
            'is_visa_needed'   => 'required|boolean',
            'country_id'       => 'nullable|exists:countries,id',
            'state_id'         => 'nullable|exists:states,id',
            'city_id'          => 'nullable|exists:cities,id',
            'enter_country_at' => 'nullable|date|exclude_if:is_rejected,1',
            'exit_country_at'  => 'nullable|date|exclude_if:is_rejected,1',
            'families'         => 'nullable|exclude_if:is_rejected,1|max:1024',
            'travel_reason'    => 'nullable|max:500|exclude_if:is_rejected,1',
        ];

    }
}
