<?php

namespace App\Http\Requests\Api\Panel\V1\WorkExperienceTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DestroyRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'workExperienceId' => $this->route('work_experience'),
            'template_id' => $this->route('template'),
            'user_id' => $this->route('user'),
        ]);
    }

    public function rules()
    {
        return [
            'user_id'       => 'numeric|required|exists:users,id',
            'template_id'   => "required|string|exists:templates,id",
            'workExperienceId' => ['required', Rule::exists('work_experiences', 'id')->where('user_id', $this->route('user'))],
        ];
    }
}
