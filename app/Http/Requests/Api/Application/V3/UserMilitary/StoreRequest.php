<?php

namespace App\Http\Requests\Api\Application\V3\UserMilitary;

use App\Constants\UserChangeConstant;
use App\Constants\UserMilitaryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        if (in_array($this->status, [
            UserMilitaryConstant::STATUS_MEDICAL,
            UserMilitaryConstant::STATUS_NON_MEDICAL,
            UserMilitaryConstant::STATUS_DONT_HAVE
        ])) {
            $this->merge([
                'country_id'          => null,
                'state_id'            => null,
                'city_id'             => null,
                'from_date'           => null,
                'training_country_id' => null,
                'training_state_id'   => null,
                'training_city_id'    => null,
                'training_from_date'  => null,
                'training_to_date'    => null,
            ]);
        }

        if ($this->status == UserMilitaryConstant::STATUS_DONT_HAVE) {
            $this->merge([
                'to_date' => null
            ]);
        }
    }

    public function rules()
    {
        return [
            'user_id'             => 'required|exists:users,id',
            'status'              => ['required', UserMilitaryConstant::STATUS_OF_FOR_VALIDATION],
            'country_id'          => [
                'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED,
                'nullable',
                'exists:countries,id'
            ],
            'state_id'            => [
                'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED,
                'nullable',
                Rule::exists('states', 'id')->where('country_id', $this->country_id)
            ],
            'city_id'             => [
                'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED,
                'nullable',
                Rule::exists('cities', 'id')->where('state_id', $this->state_id)
            ],
            'from_date'           => 'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED . '|nullable|date_format:Y-m-d',
            'to_date'             => 'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED . ',' . UserMilitaryConstant::STATUS_MEDICAL . ',' . UserMilitaryConstant::STATUS_NON_MEDICAL . '|nullable|date_format:Y-m-d',
            'description'         => 'nullable',
            'training_country_id' => [
                'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED,
                'nullable',
                'exists:countries,id'
            ],
            'training_state_id'   => [
                'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED,
                'nullable',
                Rule::exists('states', 'id')->where('country_id', $this->training_country_id)
            ],
            'training_city_id'    => [
                'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED,
                'nullable',
                Rule::exists('cities', 'id')->where('state_id', $this->training_state_id)
            ],
            'training_from_date'  => 'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED . '|nullable|date_format:Y-m-d',
            'training_to_date'    => 'required_if:status,' . UserMilitaryConstant::STATUS_FINISHED . '|nullable|date_format:Y-m-d',
            'military_body'=>'nullable',
            'service_body'=>'nullable',
        ];
    }

}
