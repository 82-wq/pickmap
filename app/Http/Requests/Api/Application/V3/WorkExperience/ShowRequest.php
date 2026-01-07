<?php

namespace App\Http\Requests\Api\Application\V3\WorkExperience;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        // set language id
        $this->merge(['id' => $this->route('work_experience')]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'id' => ['required', Rule::exists('work_experiences', 'id')->where('user_id', $this->get('user_id'))],
        ];
    }
}
