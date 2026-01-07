<?php

namespace App\Http\Requests\Panel;

use App\Constants\IntroductionConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IntroductionUpdateRequest extends FormRequest
{

    public function prepareForValidation()
    {
        $this->merge([
            'introduction_id' => $this->route('introduction')
        ]);
    }

    public function withValidator($validator)
    {
        $validator->sometimes('rewarded_visas_id','required|exists:rewarded_visas,id',function($input){
            return $input->status == IntroductionConstant::STATUS_COMMISSION;
        });
    }

    public function rules()
    {
        return [
            'introduction_id' => "required|exists:introductions,id",
            'status'          => ['required', IntroductionConstant::STATUS_VALIDATION],
            'paid_status'     => ['sometimes', IntroductionConstant::PAID_STATUS_VALIDATION],
            'note'            => 'max:500'
        ];
    }
}
