<?php

namespace App\Http\Requests\Api\Application\V3\UserAssessment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        $this->merge(['id' => $this->route('user_assessment')]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'id' => [
                'required',
                Rule::exists('user_assessments', 'id')->where('user_id', $this->get('user_id'))
            ],
            'course_code' => 'required|max:255',
            'assessment_organization' => 'required|max:255',
            'assessment_date' => 'required|date',
        ];
    }
}
