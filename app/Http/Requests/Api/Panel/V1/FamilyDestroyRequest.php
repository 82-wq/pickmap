<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;

class FamilyDestroyRequest extends FormRequest
{

    public function prepareForValidation()
    {
        $id = $this->route('family');
        $this->merge(['related_user_id' => $id]);
    }

    public function rules()
    {
        return [
            'type'            => 'required|in:partner,child,mother,father',
            'related_user_id' => 'required|exists:users,id'
        ];
    }
}
