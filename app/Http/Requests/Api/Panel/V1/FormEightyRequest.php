<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;

class FormEightyRequest extends FormRequest
{

    public function prepareForValidation()
    {
        $this->merge(['user_id'=>$this->route('user')]);
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('users.show');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'user_id'   => 'required|exists:users,id'
        ];
    }
}
