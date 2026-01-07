<?php

namespace App\Http\Requests\Api\Application\V3\UserTripHistory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

//        $this->merge(['id' => $this->route('trips_history')]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
//            'id' => [
//                'nullable',
//                Rule::exists('trips_history', 'id')->where('user_id', $this->get('user_id')),
//                ],
        ];
    }
}
