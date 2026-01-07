<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;

class UserAssessmentStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
        ]);
    }

    public function rules()
    {


        return [
            'user_id' => 'required|numeric|exists:users,id',
            'course_code' => 'required|max:255',
            'assessment_organization' => 'required|max:255',
            'assessment_date' => 'required|date',
        ];

    }
}
