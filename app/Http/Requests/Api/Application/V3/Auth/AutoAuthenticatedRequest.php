<?php

namespace App\Http\Requests\Api\Application\V3\Auth;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class AutoAuthenticatedRequest extends FormRequest
{
    protected function prepareForValidation()
    {

    }

    public function rules()
    {
        return [
            'at' => 'required|string|min:100|max:200|exists:user_login_tokens,token',
        ];

    }
}
