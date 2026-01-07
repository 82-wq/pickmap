<?php

namespace App\Http\Requests\Api\Application\V3\Certificate;

use App\Constants\CertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        // set work_experience id
        //$this->merge(['id' => $this->has('id')]);

        // merge status
        $this->merge(['status' => 'pending']);
    }

    public function rules()
    {
        return [
//            'id' => [
//                'required',
//                Rule::exists('certificates', 'id')
//                    ->where('user_id', $this->get('user_id'))
//                    ->where('id', $this->get('id'))
//            ],
            'title' => 'required|max:255',
            'company_name'       => 'required|string|max:255',

            'description' => 'nullable|max:1024',
            'link'          => 'nullable|string|max:500',
            'communication' => 'required|in:' . implode(',', CertificateConstant::communications),
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date',
            'status' => 'required|in:pending',
        ];

    }
}
