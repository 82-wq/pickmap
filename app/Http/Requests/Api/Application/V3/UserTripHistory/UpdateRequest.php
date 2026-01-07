<?php

namespace App\Http\Requests\Api\Application\V3\UserTripHistory;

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

//        $this->merge(['id' => $this->route('user_visa_history')]);

//        if ($this->get('is_rejected')) {
//            $this->merge([
//                'state_id'         => null,
//                'city_id'          => null,
//                'get_at'           => null,
//                'enter_country_at' => null,
//                'exit_country_at'  => null,
//                'travel_reason'    => null,
//                'families'         => null,
//            ]);
//        }
//        elseif (!$this->get('is_rejected')) {
//            $this->merge([
//                'rejected_at'   => null,
//                'reject_reason' => null,
//            ]);
//        }
    }

    public function rules()
    {
        $this->method('PATCH');
        return [
//            'id' => [
//                'required',
//                Rule::exists('trips_histories', 'id')->where('user_id', $this->get('user_id'))
//            ],
            'user_id' => 'required|numeric|exists:users,id',
            'is_visa_needed' => 'required|boolean',
            'country_id' =>  [
                'required',
                Rule::exists('countries', 'id'),
            ],
            'state_id' => [
                'required',
                Rule::exists('states', 'id'),
            ],
            'city_id' => [
                'required',
                Rule::exists('cities', 'id'),
            ],
            'enter_country_at' => 'required|date',
            'exit_country_at' => 'required|date',
            'travel_reason' => 'required|max:500',
            'families' => 'required|max:1024',
        ];
    }
}
