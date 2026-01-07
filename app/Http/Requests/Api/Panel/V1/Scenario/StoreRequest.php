<?php

namespace App\Http\Requests\Api\Panel\V1\Scenario;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'user_id'                    => 'required|numeric|exists:users,id',
            'age'                        => 'nullable|numeric',
            'single'                     => 'nullable|numeric',
            'education'                  => 'nullable|numeric',
            'language_certificate'       => 'nullable|numeric',
            'work_experience'            => 'nullable|numeric',
            'naati'                      => 'nullable|numeric',
            'partner'                    => 'nullable|numeric',
            'final_work_experience_code' => 'nullable|max:20',
            'appraiser_organization' => 'nullable',
            'course_title' => 'nullable',
            'description'                => 'nullable',
            'is_partner_has_assessment'                => 'nullable',
            'reference_number'                => 'nullable',
        ];
    }
}
