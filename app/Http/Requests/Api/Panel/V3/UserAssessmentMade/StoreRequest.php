<?php

namespace App\Http\Requests\Api\Panel\V3\UserAssessmentMade;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'user_id' => $this->route('user'),
            ]
        );
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'assessment_result' => 'required|in:'.implode(',',AssessmentMadeConstant::AdmissionResult),
            'final_course_code' => 'required|string',
            'date_received' => 'required|date',
            'description' => 'required|string',
        ];

    }
}
