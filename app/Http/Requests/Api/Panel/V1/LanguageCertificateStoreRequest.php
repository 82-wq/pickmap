<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class LanguageCertificateStoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'status'  => 'pending',
            'future'  => false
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
        return [
            'user_id'                => 'required|numeric|exists:users,id',
            'type'                   => 'required|in:'.implode(',',LanguageCertificateConstant::CERTIFICATES),
            'exam_reference_number'  => 'nullable|max:30',
            'overall'                => 'nullable|numeric',
            'reading'                => 'nullable|numeric',
            'writing'                => 'nullable|numeric',
            'listening'              => 'nullable|numeric',
            'speaking'               => 'nullable|numeric',
            'get_certificate_at'     => 'nullable|date',
            'certificate_expired_at' => 'nullable|date',
            'status'                 => 'in:pending'
        ];
    }
}
