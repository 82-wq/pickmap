<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CertificateConstant;
use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CertificateMediaUpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
        ]);

    }

    public function rules()
    {
        return [
            'status' => 'required|in:'.implode(',',CertificateConstant::Status),
            'reject_note' => 'nullable',
        ];

    }
}
