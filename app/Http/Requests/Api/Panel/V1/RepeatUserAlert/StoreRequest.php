<?php

namespace App\Http\Requests\Api\Panel\V1\RepeatUserAlert;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_alert_id' => "required|exists:user_alerts,id",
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
