<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\AustralianFamilyConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AustralianFamilyDeleteRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id'      => $this->route('australian_family'),
        ]);
    }

    public function rules()
    {
        return [
            'user_id'          => 'required|numeric|exists:users,id',
            'id'               => [
                'required',
                Rule::exists('australian_families', 'id')->where('user_id', $this->get('user_id'))
            ],
        ];
    }
}
