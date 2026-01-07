<?php

namespace App\Http\Requests\Api\Panel\V3\CurrencyPrice;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }

    public function rules():array
    {
        return [
            'price' => 'required|numeric|min:0',
        ];

    }
}
