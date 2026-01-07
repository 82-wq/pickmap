<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return TRUE;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $maxLength = config('app.max_string_length');
        $rules = [
            'id'     => "nullable|string|exists:services,id",
            'name'   => "required|string|max:$maxLength",
            'price'  => "nullable|",
            'unit'   => "required|string",
            'amount' => "nullable|",
            'link'   => "nullable|string|max:1000",
        ];
        switch ($this->method()) {
            case 'POST':
                break;
            case 'PATCH':
                $rules['id'] = "required|string|exists:services,id";
                break;
        }
        return $rules;
    }
}
