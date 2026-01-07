<?php

namespace App\Http\Requests\Api\Panel\V1;

use Illuminate\Foundation\Http\FormRequest;

class FamilyStoreRequest extends FormRequest
{

    public function rules()
    {
        return [
            'type'            => 'required|in:partner,child,mother,father',
            'related_user_id' => 'required|exists:users,id',
        ];
    }
}
