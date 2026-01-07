<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Rules\NationalCode;
use Illuminate\Foundation\Http\FormRequest;

class UserIndexRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type'         => 'nullable|in:partner,father,mother,child',
            'main_user_id' => 'required_with:type|exists:users,id',
        ];
    }
}
