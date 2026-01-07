<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityIndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'state_id' => $this->route('state'),
        ]);
    }

    public function rules()
    {

        return [
            'state_id' => 'required|exists:states,id'
        ];
    }
}
