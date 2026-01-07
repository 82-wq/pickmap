<?php

namespace App\Http\Requests\Api\Application\V3\LanguageCertificate;

use App\Constants\LanguageCertificateConstant;
use App\Http\Requests\BaseRequest;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends BaseRequest
{
    protected function prepareForValidation()
    {

        // merge status = pending
        $this->merge([
            'status' => 'pending',
            'future' => false
        ]);

        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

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

        $rules = [
            'user_id'                => 'required|numeric|exists:users,id',
            'type'                   => 'required|in:'.$certificates,
            'overall'                => 'required|numeric',
            'get_certificate_at'     => 'required|date',
            'certificate_expired_at' => 'required_if:future,false|exclude_if:future,true|date',
            'reading'                => 'required_if:future,false|exclude_if:future,true|numeric',
            'writing'                => 'required_if:future,false|exclude_if:future,true|numeric',
            'listening'              => 'required_if:future,false|exclude_if:future,true|numeric',
            'speaking'               => 'required_if:future,false|exclude_if:future,true|numeric',
            'status'                 => 'in:pending',
        ];

        if ($this->type == 'naati')
        {
            $rules = [
                'user_id' => 'numeric|required|exists:users,id',
                'get_certificate_at'     => 'required|date',
                'certificate_expired_at' => 'required_if:future,false|exclude_if:future,true|date',
                'type'                   => 'required|in:'.$certificates,
                'status'                 => 'in:pending',
            ];
        }

        return $rules;
    }
}
