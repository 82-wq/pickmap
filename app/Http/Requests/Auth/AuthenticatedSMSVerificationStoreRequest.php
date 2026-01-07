<?php

namespace App\Http\Requests\Auth;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class AuthenticatedSMSVerificationStoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {

    }

    public function rules()
    {
        return [
            'email'         => 'required|string|email|min:3|max:75|exists:users,email',
            'password'      => 'required|string|min:6|max:50',
            'g-recaptcha-response' => [(app()->environment('testing') ? 'nullable' : 'required'),'recaptcha'],
        ];

    }
}
