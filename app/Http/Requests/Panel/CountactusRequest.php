<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed apply_id
 * @property mixed user_id
 * @property mixed visa_id
 * @property mixed contact_with
 * @property mixed contact_result
 * @property mixed message
 */
class CountactusRequest extends FormRequest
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
        $rules = [
            'apply_id'     => "required|exists:applies,id",
            'user_id'      => "required|exists:users,id",
            'visa_id'      => "required|exists:countries,id",
        ];
        switch ($this->method()) {
            case 'POST':
                $rules['contact_with'] = "required|in:lawyer,consultant,finance";
                break;
            case 'PATCH':
                $rules['contact_result'] = "required|max:500";
                $rules['message'] = "required|max:1000";
                break;
        }
        return $rules;
    }
}
