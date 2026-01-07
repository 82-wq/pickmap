<?php

namespace App\Http\Requests\Api\Application\V3\WorkExperience;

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
        $this->merge(['id' => $this->route('work_experience')]);

        // merge status
        $this->merge(['status' => 'pending']);


        if ($this->has('is_until_now') && $this->is_until_now) {
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }

    public function rules()
    {
        if ($this->has('user_draft') && !empty($this->user_draft)) {
            return [
                'id'         => [
                    'required',
                    Rule::exists('work_experiences', 'id')->where('user_id', $this->get('user_id'))
                ],
                'user_draft' => 'nullable|string',
            ];
        }
        else {
            return [
                'id'            => [
                    'required',
                    Rule::exists('work_experiences', 'id')->where('user_id', $this->get('user_id'))
                ],
                'title'         => 'required|max:255',
                'company'       => 'required|max:255',
                'has_insurance' => 'required|boolean',
                'country_id'    => 'required|numeric|exists:countries,id',
                'state_id'      => [
                    'required',
                    'numeric',
                    Rule::exists('states', 'id')->where('country_id', $this->get('country_id'))
                ],
                'city_id'       => [
                    'required',
                    'numeric',
                    Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))
                ],
                'address'       => 'required|max:500',
                'is_until_now'  => 'nullable|boolean',
                'description'  => 'nullable|max:1024',
                'from_date'     => 'required|date',
                'to_date'       => 'required|date',
                'type'          => 'required|in:full_time,part_time',
                'hours'         => 'required|numeric',
                'status'        => 'in:pending'
            ];
        }
    }
}
