<?php

namespace App\Http\Requests\Api\Panel\V3\ApplyAssessmentWorkExperienceScore;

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
            'user_id' => $this->route('user'),
            'id'      => $this->route('gap')
        ]);
    }

    public function rules()
    {

        return [
            'id'           => ['required', Rule::exists('gaps', 'id')->where('user_id', $this->user_id)],
        ];

    }
}
