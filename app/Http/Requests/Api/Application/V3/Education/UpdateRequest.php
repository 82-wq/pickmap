<?php

namespace App\Http\Requests\Api\Application\V3\Education;

use App\Constants\EducationConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // if type : primary_school OR first_high_school
        if (in_array($this->get('type'), ['primary_school', 'first_high_school'])) {
            $this->merge([
                'average' => null,
                'field'   => null,
            ]);
        }

        // if type : primary_school OR first_high_school
        if (in_array($this->get('type'), [
            'primary_school',
            'first_high_school',
            'diploma',
            'pre-college',
            'associate',
            'bachelor',
            'other_certificates'
        ])) {
            $this->merge([
                'campus_name' => null,
            ]);
        }

        // if type : primary_school OR first_high_school
        if (in_array($this->get('type'), ['primary_school', 'first_high_school', 'diploma', 'pre-college'])) {
            $this->merge([
                'degree_type' => null,
            ]);
        }

        // merge status & id
        $this->merge([
            'status' => 'pending',
            'id'     => $this->route('education')
        ]);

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
        //Rule::exists('educations', 'id')->where('user_id', $this->user_id)
        return [
            'id'           => ['required'],
            'type'         => 'required|in:'.implode(',',EducationConstant::CERTIFICATES),
            'name'         => 'required|max:255',
            'country_id'   => 'required|exists:countries,id',
            'state_id'     => ['required', Rule::exists('states', 'id')->where('country_id', $this->get('country_id'))],
            'city_id'      => ['required', Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))],
            'is_until_now' => 'nullable|boolean',
            'from_date'    => 'required|date',
            'to_date'      => 'required|date',
            'address'      => 'required|max:500',
            'average'      => 'required_if:type,diploma,pre-college,associate,bachelor,master,phd,other_certificates|nullable|numeric',
            'field'        => 'required_if:type,diploma,pre-college,associate,bachelor,master,phd,other_certificates|nullable|max:255',
            'campus_name'  => 'required_if:type,master,phd|max
            :127',
            'degree_type'  => [
                'required_if:type,associate,bachelor,master,phd,other_certificates',
                'nullable',
                EducationConstant::DEGREE_TYPE_FOR_VALIDATION
            ],
            'status'       => 'in:pending',
        ];
    }
}
