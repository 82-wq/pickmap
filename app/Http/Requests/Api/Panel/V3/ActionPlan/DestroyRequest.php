<?php

namespace App\Http\Requests\Api\Panel\V3\ActionPlan;

use Illuminate\Foundation\Http\FormRequest;

class DestroyRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('action_plan')]);
    }

    public function rules()
    {
        return ['id' => 'required|exists:action_plans,id'];
    }
}
