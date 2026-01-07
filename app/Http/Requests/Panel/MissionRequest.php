<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class MissionRequest extends FormRequest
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
        $maxLength = 1000;
        $id = $this->get('id');
        $rules = [
            'id' => "nullable|string|exists:missions,id",
        ];
        switch ($this->method()) {
            case 'POST':
                $rules['name'] = "required|string|unique:missions,name|max:$maxLength";
                $rules['en_name'] = "required|string|unique:missions,en_name|max:$maxLength";
                $rules['is_head'] = "nullable";
                break;
            case 'PATCH':
                $rules['id'] = "required|string|exists:missions,id";
                $rules['name'] = "required|string|unique:missions,name,$id,id|max:$maxLength";
                $rules['en_name'] = "required|string|unique:missions,en_name,$id,id|max:$maxLength";
                $rules['is_head'] = "nullable";
                break;
        }
        return $rules;
    }


}
