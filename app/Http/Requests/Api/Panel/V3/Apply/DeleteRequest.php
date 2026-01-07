<?php

namespace App\Http\Requests\Api\Panel\V3\Apply;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use PHPUnit\TextUI\XmlConfiguration\Constant;

class DeleteRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'id'      => $this->route('gap')
        ]);
    }

    public function rules()
    {

        return [
            'id'           => 'required|exists:applies,id',
        ];

    }
}
