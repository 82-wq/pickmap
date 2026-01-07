<?php

namespace App\Http\Requests\Api\Panel\V3\ApplyAssessmentWorkExperienceScore;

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
        $this->merge([
            'user_id' => $this->route('user'),
        ]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
        ];
    }
}
