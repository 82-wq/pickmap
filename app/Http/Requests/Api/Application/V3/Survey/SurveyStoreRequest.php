<?php

namespace App\Http\Requests\Api\Application\V3\Survey;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class SurveyStoreRequest extends FormRequest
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
            'apply_id' => 'nullable|numeric|exists:applies,id',
            'survey_id' => 'required|numeric|exists:survey,id',
        ];

    }
}
