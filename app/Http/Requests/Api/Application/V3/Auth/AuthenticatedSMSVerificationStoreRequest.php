<?php

namespace App\Http\Requests\Api\Application\V3\Auth;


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
            'mobile'         => 'required|numeric',
            'email'    => 'required|string|email|min:3|max:75',
//            'password'      => 'required|string|min:6|max:50',
        ];

    }
}
