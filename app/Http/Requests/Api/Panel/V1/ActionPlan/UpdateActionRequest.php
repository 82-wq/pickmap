<?php

namespace App\Http\Requests\Api\Panel\V1\ActionPlan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateActionRequest extends FormRequest
{
    public function rules()
    {
        return [
            'id' => 'required|exists:action_plans,id',
            'type' => 'nullable',
        ];
    }
}
