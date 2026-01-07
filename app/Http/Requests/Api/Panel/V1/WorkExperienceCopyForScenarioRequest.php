<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkExperienceCopyForScenarioRequest extends FormRequest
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
            'user_id'                => 'numeric|required|exists:users,id',
        ];
    }
}
