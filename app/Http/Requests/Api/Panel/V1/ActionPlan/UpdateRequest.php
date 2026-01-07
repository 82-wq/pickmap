<?php

namespace App\Http\Requests\Api\Panel\V1\ActionPlan;

use App\Constants\ActionPlanConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('action_plan')]);

        if (!is_array($this->get('tags'))) {
            $this->merge(['tags' => json_decode($this->get('tags'))]);
        }

        // set timezone to deadline_date
        if (!empty(auth()->User()->timezone)) {
            $timezone = auth()->User()->timezone;
        }
        else {
            $timezone = 'Asia/Tehran';
        }
        $deadlineDate = strtotime($this->get('deadline_date'). ' ' . $timezone);
        $this->merge(['deadline_date' => date('Y-m-d H:i:s',$deadlineDate)]);

    }

    public function rules()
    {
        return [
            'id' => 'required|exists:action_plans,id',
            'tags' => 'nullable|array',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png',
            'type' => 'nullable|in:'.implode(',',ActionPlanConstant::TYPES),
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'deadline_date' => 'required|date'
        ];
    }
}
