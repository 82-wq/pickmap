<?php

namespace App\Http\Requests\Api\Panel\V3\UserAssessmentMade;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Http\Requests\BaseRequest;

class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'user_id' => (int) $this->route('user'),
                'id' => (int) $this->route('assessments-made'),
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
