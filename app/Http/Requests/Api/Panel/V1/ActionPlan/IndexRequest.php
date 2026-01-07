<?php

namespace App\Http\Requests\Api\Panel\V1\ActionPlan;

use App\Constants\ActionPlanConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexRequest extends FormRequest
{

    public function rules()
    {
        return [
            'creator_id' => 'nullable|numeric|exists:users,id',
            'assignee_id' => 'nullable|numeric|exists:users,id',
            'client_id' => 'nullable|numeric|exists:users,id',
            'visa_id' => 'nullable|numeric|exists:visas,id',
            'apply_id' => ['nullable', Rule::exists('applies', 'id')->where('user_id', $this->get('client_id'))],
            'limit' => 'nullable|in:10,20,50,100,200',
            'action_type' => 'nullable|in:process,complete,deadline',
            'priority' => 'nullable|in:low,high,medium',
            'search' => 'nullable|string|max:500',
            'order' => 'nullable|in:deadline_date',
            'type' => 'nullable|in:'.implode(',',ActionPlanConstant::TYPES),
            'dir' => 'required_if:order,deadline_date|nullable|in:desc,asc',
        ];
    }

    public function passedValidation()
    {
        if(!$this->get('order')) {
            $this->merge([
                'order' => 'id',
                'dir'   => 'desc'
            ]);
        }
    }

}
