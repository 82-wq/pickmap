<?php

namespace App\Http\Requests\Api\Application\V3\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    protected function prepareForValidation()
    {

    }

    public function rules()
    {
        return [
            'token' => 'required|string|min:100|max:191|exists:password_resets,token',
            'password' => 'required|string|min:6|max:50|confirmed',
//            'password_confirmation' => 'required|string|min:6|max:50',
        ];
    }
}
