<?php

namespace App\Http\Requests\Api\Panel\V3\ActionPlanComment;

use Illuminate\Foundation\Http\FormRequest;

class DestroyRequest extends FormRequest
{
    protected function prepareForValidation()
    {
    }

    public function rules()
    {
//        return ['id' => 'required|exists:action_plan_comments,id'];
    }
}
