<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\WorkExperienceConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkExperienceStoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
            'status'  => 'pending'
        ]);

        if ($this->has('is_until_now') && $this->is_until_now) {
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }

        if ($this->has('is_scenario') && !$this->is_scenario){
            $this->merge([
                'is_scenario' => null
            ]);
        }
    }

    public function rules()
    {
        $country_id = $this->get('country_id');
        $state_id = $this->get('state_id');

        return [
            'user_id'                => 'numeric|required|exists:users,id',
            'visa_id'                => 'nullable',
            'apply_id'                => 'nullable',
            'status'                 => 'required|in:pending',
            'title'                  => 'required|max:255',
            'company'                => 'required|max:255',
            'code'                   => 'nullable|max:20',
            'code_description'       => 'nullable|max:1024',
            'used_for.*'             => ['nullable', WorkExperienceConstant::USER_FOR_FOR_VALIDATION],
            'country_id'             => 'nullable|exists:countries,id',
            'state_id'               => ['nullable', 'exists:states,id'],
            'city_id'                => ['nullable', 'exists:cities,id'],
            'has_insurance'          => 'nullable|boolean',
            'address'                => 'nullable|max:500',
            'from_date'              => 'nullable|date',
            'to_date'                => 'nullable|date',
            'is_until_now'           => 'nullable|boolean',
            'description'            => 'nullable|max:1024',
            'type'                   => 'nullable|in:full_time,part_time',
            'hours'                  => 'nullable|numeric',
            'user_draft'             => 'nullable|string',
            'user_draft_status'      => 'nullable|in:pending,accepted,rejected',
            'user_draft_reject_note' => 'required_if:user_draft_status,rejected|nullable|string',
            'is_scenario'            => 'nullable|boolean'
        ];

    }
}
