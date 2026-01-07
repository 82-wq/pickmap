<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CertificateConstant;
use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CertificateMediaStoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'status' => 'pending'
        ]);

    }

    public function rules()
    {
        return [
            'user_id' => 'numeric|required|exists:users,id',
            'certificate_id' => 'numeric|required|exists:certificates,id',
            'title' => 'required|max:255',
            'status' => 'required|in:pending',
            'file' => 'required|mimes:pdf',
        ];

    }
}
