<?php

namespace App\Http\Requests\Api\Application\V3\AustralianFamily;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }

        // set australian_family id
        $this->merge(['id' => $this->route('australian_family')]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'id' => ['required', Rule::exists('australian_families', 'id')->where('user_id', $this->get('user_id'))],
        ];
    }
}
