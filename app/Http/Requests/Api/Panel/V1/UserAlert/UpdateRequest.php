<?php

namespace App\Http\Requests\Api\Panel\V1\UserAlert;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('user_alert')]);

        // array visas
        if (!is_array($this->get('visas'))) {
            $this->merge(['visas' => json_decode($this->get('visas'))]);
        }

        // convert text to slug
        $this->merge(['en_slug' => Str::slug($this->get('en_slug'))]);
    }

    public function rules()
    {
        return [
            'id' => "required|exists:user_alerts,id",
            'fa_name' => "required|string|max:100",
            'en_name' => "required|string|max:100",
            'en_slug' => 'required|string|max:100|unique:user_alerts,en_slug,'.$this->get('id'),
            'is_active' => "required|boolean",
            'visas' => 'nullable|array'
        ];
    }
}
