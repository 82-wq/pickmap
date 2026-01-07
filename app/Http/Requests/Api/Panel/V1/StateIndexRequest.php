<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StateIndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'country_id' => $this->route('country'),
        ]);
    }

    public function rules()
    {

        return [
            'country_id'    => 'required|exists:countries,id',
        ];
    }
}
