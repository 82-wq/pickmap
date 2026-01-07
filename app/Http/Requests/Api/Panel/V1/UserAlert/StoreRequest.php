<?php

namespace App\Http\Requests\Api\Panel\V1\UserAlert;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (!is_array($this->get('visas'))) {
            $this->merge(['visas' => json_decode($this->get('visas'))]);
        }

        // convert text to slug
        $this->merge(['en_slug' => Str::slug($this->get('en_slug'))]);
    }

    public function rules()
    {
        return [
            'fa_name' => "required|string|max:100",
            'en_name' => "required|string|max:100",
            'en_slug' => "required|string|max:100|unique:user_alerts",
            'is_active' => "required|boolean",
            'visas' => 'nullable|array'
        ];
    }

}
