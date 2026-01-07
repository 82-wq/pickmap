<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
        $id = $this->get('id');
        $rules = [
            'id'         => "nullable|string|exists:countries,id",
            'visa_id'         => "nullable",
            'model_name' => "required|string",
            'name'       => "required|string",
            'en_name'    => "required|string",
            'other'      => "nullable",
        ];
        return $rules;
    }


}
