<?php

namespace App\Http\Requests\Api\Panel\V1;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\LanguageCertificateConstant;

class LanguageCertificateUpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'id'      => $this->route('language_certificate'),
//            'future'  => false
        ]);

        if ($this->has('get_month') && $this->get_month >= 1 && $this->get_month <= 12) {
            $this->merge([
                'get_certificate_at' => Carbon::now()->addMonths($this->get_month)->format('Y-m-d'),
                'future'             => true
            ]);
        }

        if ($this->future) {
            $this->merge([
                'certificate_expired_at' => null,
                'reading'                => null,
                'writing'                => null,
                'listening'              => null,
                'speaking'               => null,
            ]);
        }
    }

    public function rules()
    {
        $certificates = LanguageCertificateConstant::CERTIFICATES;
        $certificates = implode(',',$certificates);
        return [
            'id'                     => [
                'required',
                Rule::exists('language_certificates', 'id')->where('user_id', $this->user_id)
            ],
            'status'                 => 'required|in:pending,accepted,rejected,naati',
            'type'                   => 'required|in:'.$certificates,
            'exam_reference_number'  => 'nullable|max:30',
            'overall'                => 'nullable|numeric',
            'reading'                => 'nullable|numeric',
            'writing'                => 'nullable|numeric',
            'listening'              => 'nullable|numeric',
            'speaking'               => 'nullable|numeric',
            'get_certificate_at'     => 'nullable|date',
            'certificate_expired_at' => 'nullable|date',
            'reject_note'            => 'required_if:status,rejected'
        ];
    }
}
