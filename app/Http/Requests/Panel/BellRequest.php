<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed apply_id
 * @property mixed user_id
 * @property mixed visa_id
 * @property mixed title
 * @property mixed text
 */
class BellRequest extends FormRequest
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
            'filter' => "required|in:allUsers,someUsers,byVisa",
            'title'  => "required|max:255",
            'text'   => "required",
        ];
        switch ($this->method()) {
            case 'POST':
                $rules['user_id'] = "required_if:filter,==,someUsers|array";
                $rules['visa_id'] = "required_if:filter,==,byVisa";
                $rules['contract_type'] = "required_if:filter,==,byVisa";
                break;
            case 'PATCH':
                break;
        }
        return $rules;
    }


}
