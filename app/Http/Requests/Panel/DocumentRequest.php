<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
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

    protected function prepareForValidation() {
        $need_confirm_by_user = $this->get('need_confirm_by_user') === null ? 0 : 1;
        $this->merge(['need_confirm_by_user' => $need_confirm_by_user]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'id'       => "nullable|string|exists:documents,id",
            'name'     => "required|string|max:70",
            'en_name'  => "required|string|max:255",
            'type'     => "required|string|in:image,video,audio,document",
            'mimes'    => "required|string|max:80",
            'max_size' => "required|integer",
            'need_confirm_by_user' => "nullable|boolean",
        ];
        return $rules;
    }
}
