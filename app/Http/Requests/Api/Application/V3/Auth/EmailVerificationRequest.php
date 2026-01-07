<?php

namespace App\Http\Requests\Api\Application\V3\Auth;

use Illuminate\Foundation\Http\FormRequest;

class EmailVerificationRequest extends FormRequest
{
    protected function prepareForValidation()
    {

    }

    public function rules()
    {
        return [
            'email' => 'required|email|min:3|max:75|exists:users,email',
        ];
    }
}
