<?php

namespace App\Http\Requests\Api\Panel\V1\ActionPlan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{

    public function rules()
    {
        return [
            'action_plan_id' => 'required|exists:action_plans,id',
            'comment' => 'nullable|string|max:10000'
        ];
    }

}
