<?php

namespace App\Http\Requests\Api\Application\V3\WorkExperience;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        // merge status
        $this->merge(['status' => 'pending']);

        if ($this->has('is_until_now') && $this->is_until_now){
            $this->merge([
                'to_date' => Carbon::now()->format('Y-m-d')
            ]);
        }
    }

    public function rules()
    {
        return [
            'user_id'       => 'required|numeric|exists:users,id',
            'title'         => 'required|max:255',
            'company'       => 'required|max:255',
            'has_insurance' => 'required|boolean',
            'country_id'    => 'required|exists:countries,id',
            'state_id'      => [
                'required',
                Rule::exists('states', 'id')->where('country_id', $this->get('country_id'))
            ],
            'city_id'       => ['required', Rule::exists('cities', 'id')->where('state_id', $this->get('state_id'))],
            'address'       => 'required|max:500',
            'is_until_now'  => 'nullable|boolean',
            'description'  => 'nullable|max:1024',
            'from_date'     => 'required|date',
            'to_date'       => 'required|date',
            'type'          => 'required|in:full_time,part_time',
            'hours'         => 'required|numeric',
            'status'        => 'in:pending',
            'user_draft'    => 'nullable|string',
        ];
    }
}
