<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkExperienceDeleteRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('work_experience'),
        ]);
    }

    public function rules()
    {
        $user_id = $this->route('user');

        return [
            'id' => ['required', Rule::exists('work_experiences', 'id')->where('user_id', $user_id)],
        ];
    }
}