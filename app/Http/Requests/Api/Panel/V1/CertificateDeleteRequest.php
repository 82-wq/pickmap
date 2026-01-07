<?php

namespace App\Http\Requests\Api\Panel\V1;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CertificateDeleteRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'id' => $this->route('certificate'),
        ]);
    }
    public function rules()
    {
        $user_id = $this->route('user');
        return [
            'id' => ['required', Rule::exists('certificates', 'id')->where('user_id', $user_id)],
        ];
    }
}
