<?php

namespace App\Http\Requests\Api\Panel\V3\Education;


use App\Constants\AddressConstant;
use App\Constants\EducationConstant;
use App\Constants\LanguageCertificateConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['user_id' => $this->route('user'),]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'type' => 'required|in:' . implode(',', EducationConstant::CERTIFICATES),
            'degree_type' => 'required|in:' . implode(',', EducationConstant::DEGREE_TYPES),
            'name' => 'nullable|string|max:191',
            'university_section' => 'nullable|string|max:50',
            'country_id' => 'required|numeric|exists:countries,id',
            'state_id' => 'required|numeric|exists:states,id',
            'city_id' => 'required|numeric|exists:cities,id',
            'from_date' => 'required|date',
            'to_date' => 'nullable|date',
            'is_until_now' => 'nullable',
            'address' => 'nullable|string|max:191',
            'average' => 'nullable',
            'field' => 'nullable|string|max:191',
            'campus_name' => 'nullable|string|max:191',
            'reject_note' => 'nullable|string|max:5000',
            'status' => 'in:'. implode(',', EducationConstant::STATUES)
        ];

    }
}
