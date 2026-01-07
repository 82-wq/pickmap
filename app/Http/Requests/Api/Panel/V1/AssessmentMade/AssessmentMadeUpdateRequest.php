<?php

namespace App\Http\Requests\Api\Panel\V1\AssessmentMade;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssessmentMadeUpdateRequest extends FormRequest
{
//    protected function prepareForValidation()
//    {
//        $this->request->add([
//            'user_id' => $this->route('user'),
//            'id' => $this->route('user_assessments_made')
//        ]);
//    }

    public function rules()
    {
        return [
//            'id' => [
//                    'required',
//                    Rule::exists('user_assessments_made', 'id')->where('user_id', $this->get('user_id'))
//            ],
            'id' => 'numeric|required|exists:user_assessments_made,id',
            'user_id' => 'numeric|required|exists:users,id',
            'assessment_result' => 'nullable',
            'final_course_code' => 'nullable',
            'date_received' => 'nullable',
            'description' => 'nullable',
//            'reference_number' => 'nullable',
        ];

    }
}
