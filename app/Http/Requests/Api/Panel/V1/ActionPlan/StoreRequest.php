<?php

namespace App\Http\Requests\Api\Panel\V1\ActionPlan;

use App\Constants\ActionPlanConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!is_array($this->get('tags'))) {
            $this->merge(['tags' => json_decode($this->get('tags'))]);
        }

        // set creator_id
        $this->merge(['creator_id' => auth()->user()->id]);

        // set timezone to deadline_date
        if (!empty(auth()->User()->timezone)) {
            $timezone = auth()->User()->timezone;
        }
        else {
            $timezone = 'Asia/Tehran';
        }
        $deadlineDate = strtotime($this->get('deadline_date',now()->format('Y-m-d H:i:s')). ' ' . $timezone);
        $this->merge(['deadline_date' => date('Y-m-d H:i:s',$deadlineDate)]);
    }

    public function rules()
    {
        return [
            'tags' => 'nullable|array',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png',
            'type' => 'nullable|in:'.implode(',',ActionPlanConstant::TYPES),
            'apply_id' => ['nullable', Rule::exists('applies', 'id')->where('user_id', $this->get('client_id'))],
            'client_id' => 'nullable|numeric|exists:users,id',
            'creator_id' => 'required',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'deadline_date' => 'required|date'
        ];
    }
}
