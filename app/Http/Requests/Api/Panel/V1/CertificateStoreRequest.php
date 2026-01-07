<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\CertificateConstant;
use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CertificateStoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'status' => 'pending'
        ]);

//        if ($this->has('is_until_now') && $this->is_until_now) {
//            $this->merge([
//                'end_date' => Carbon::now()->format('Y-m-d')
//            ]);
//        }
    }

    public function rules()
    {
        return [
            'user_id' => 'numeric|required|exists:users,id',
            'visa_id' => 'required|exists:visas,id',
            'apply_id' => 'nullable',
            'status' => 'required|in:pending',
            'title' => 'required|max:255',
            'company_name' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'link' => 'nullable|max:1024',
            'communication' => 'required|in:' . implode(',', CertificateConstant::communications),

        ];

    }
}
