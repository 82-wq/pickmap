<?php

namespace App\Http\Requests\Api\Panel\V1\AssessmentMade;

use Illuminate\Foundation\Http\FormRequest;

class AssessmentMadeStoreRequest extends FormRequest
{
//    protected function prepareForValidation()
//    {
//        $this->merge([
//            'user_id' => $this->route('user'),
//        ]);
//    }

    public function rules()
    {
        return [
            'user_id' => 'numeric|required|exists:users,id',
            'assessment_result' => 'nullable',
            'final_course_code' => 'nullable',
            'date_received' => 'nullable',
            'description' => 'nullable',
            'reference_number' => 'nullable',
        ];

    }
}
