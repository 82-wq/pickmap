<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\UserConstant;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EducationDeleteRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('education'),
            'user_id' => $this->route('user')
        ]);
    }

    public function rules()
    {
        return [
            'id' => ['required', Rule::exists('educations', 'id')->where('user_id', $this->user_id)]
        ];
    }
}
