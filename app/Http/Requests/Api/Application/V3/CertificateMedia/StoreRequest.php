<?php

namespace App\Http\Requests\Api\Application\V3\CertificateMedia;

use App\Constants\CertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
        // merge status
        $this->merge(['status' => 'pending']);
    }

    public function rules()
    {
        return [
            'user_id' => 'numeric|required|exists:users,id',
            'status' => 'required|in:pending',
            'title' => 'required|max:255',
            'file' => 'required|mimes:pdf',
            'certificate_id' => 'numeric|required|exists:certificates,id',
        ];
    }
}
