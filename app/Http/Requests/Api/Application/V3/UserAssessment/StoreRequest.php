<?php

namespace App\Http\Requests\Api\Application\V3\UserAssessment;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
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
