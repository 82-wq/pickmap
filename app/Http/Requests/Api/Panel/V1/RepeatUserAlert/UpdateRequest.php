<?php

namespace App\Http\Requests\Api\Panel\V1\RepeatUserAlert;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('repeat_user_alert')]);
    }

    public function rules()
    {
        return [
            'id' => "required|exists:repeat_user_alert,id",
            'number' => "required|numeric|min:1|max:1000",
            'date_type' => "required|in:day,week,month,year",
            'action_type' => "required|in:before,after",
            'title' => "required|string|max:100",
            'text' => "required|string|max:5000",
            'en_title' => "nullable|string|max:100",
            'en_text' => "nullable|string|max:5000",
        ];
    }
}
