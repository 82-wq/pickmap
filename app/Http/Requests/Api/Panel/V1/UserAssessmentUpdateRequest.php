<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserAssessmentUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id' => $this->route('assessment')
        ]);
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
