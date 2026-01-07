<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\UserVisaHistoryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserVisaHistoryDeleteRequest extends FormRequest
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
            'user_id' => 'required|numeric|exists:users,id',
            'id'      => [
                'required',
                Rule::exists('user_visa_histories', 'id')->where('user_id', $this->get('user_id'))
            ],
        ];
    }
}
