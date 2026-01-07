<?php

namespace App\Http\Requests\Api\Panel\V3\CurrencyPrice;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Http\Requests\BaseRequest;

class UpdateRequest extends BaseRequest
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
