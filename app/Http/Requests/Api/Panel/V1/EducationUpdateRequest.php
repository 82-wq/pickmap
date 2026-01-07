<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\EducationConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EducationUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'id'      => $this->route('education'),
            'user_id' => $this->route('user')
        ]);

        if ($this->has('is_until_now') && $this->is_until_now) {
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }

    public function rules()
    {

        return [
            'id'                 => ['required', Rule::exists('educations', 'id')->where('user_id', $this->user_id)],
            'status'             => 'required|in:pending,accepted,rejected',
            'type'               => 'required|in:'.implode(',',EducationConstant::CERTIFICATES),
            'name'               => 'nullable|max:255',
            'university_section' => 'nullable|numeric|in:1,2,3',
            'country_id'         => 'nullable|exists:countries,id',
            'state_id'           => [
                'nullable',
                'exists:states,id'
            ],
            'city_id'            => [
                'nullable',
                'exists:cities,id'
            ],
            'is_until_now'       => 'nullable|boolean',
            'from_date'          => 'nullable|date',
            'to_date'            => 'nullable|date',
            'address'            => 'nullable|max:500',
            'average'            => 'nullable|numeric',
            'field'              => 'max:255',
            'campus_name'        => 'nullable|max:127',
            'degree_type'        => ['nullable' , EducationConstant::DEGREE_TYPE_FOR_VALIDATION],
            'reject_note'        => 'required_if:status,rejected'
        ];
    }
}
