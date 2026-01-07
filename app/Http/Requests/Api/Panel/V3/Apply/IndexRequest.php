<?php

namespace App\Http\Requests\Api\Panel\V3\Apply;

use App\Constants\AustralianFamilyConstant;
use App\Constants\CountryConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use PHPUnit\TextUI\XmlConfiguration\Constant;

class IndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
    }

    public function rules()
    {
        return [];
    }
}
