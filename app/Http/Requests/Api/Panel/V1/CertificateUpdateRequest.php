<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CertificateConstant;
use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CertificateUpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user')
        ]);

        if ($this->has('is_until_now') && $this->is_until_now){
            $this->merge([
                'end_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }

    public function rules()
    {
        return [
            'id'                => 'nullable',
            'visa_id' => 'required|exists:visas,id',
            'apply_id'                => 'nullable',
            'user_id'                => 'numeric|required|exists:users,id',
            'status' => 'nullable|in:'. implode(',',CertificateConstant::Status),
            'title' => 'nullable|max:255',
            'company_name' => 'nullable|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'link' => 'nullable|max:1024',
            'reject_note' => 'nullable|max:1024',
            'communication' => 'nullable|in:' . implode(',', CertificateConstant::communications),
        ];

    }
}
