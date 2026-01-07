<?php

namespace App\Http\Requests\Api\Application\V3\Education;

use App\Constants\EducationConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge status = pending
        $this->merge(['status' => 'pending']);

        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        if ($this->has('is_until_now') && $this->is_until_now) {
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }

    public function rules()
    {
//        return [];
        return [
            'user_id'      => 'numeric|required|exists:users,id',
            'type'         => 'required|in:'.implode(',',EducationConstant::CERTIFICATES),
            'name'         => 'required|max:255',
            'country_id'   => 'required|exists:countries,id',
            'state_id'     => ['required', Rule::exists('states', 'id')->where('country_id', $this->get('country_id'))],
            'city_id'      => ['required', Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))],
            'is_until_now' => 'nullable|boolean',
            'from_date'    => 'required|date',
            'to_date'      => 'required|date',
            'address'      => 'required|max:500',
            'average'      => 'required_if:type,diploma,pre-college,associate,bachelor,master,phd,other_certificates|exclude_if:type,primary_school,first_high_school|numeric',
            'field'        => 'required_if:type,diploma,pre-college,associate,bachelor,master,phd,other_certificates|exclude_if:type,primary_school,first_high_school|max:255',
            'campus_name'  => 'required_if:type,master,phd|nullable|max:127',
            'degree_type'  => [
                "nullable",
                'required_if:type,associate,bachelor,master,phd,other_certificates',
                'exclude_if:type,primary_school,first_high_school,diploma,pre-college',
                EducationConstant::DEGREE_TYPE_FOR_VALIDATION
            ],
            'status'       => 'in:pending',
        ];
    }
}
