<?php

namespace App\Http\Requests\Api\Panel\V3\ActionPlan;

use App\Constants\ActionPlanConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {}

    public function rules()
    {
        return [
            'id' => 'required|exists:action_plans,id',
            'file' => 'nullable',
        ];
    }
}
