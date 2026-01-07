<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Models\User;
use App\Rules\NationalCode;
use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'national_code' => [
                'required_if:is_national_code_active,1,true',
                'min:10',
                'max:10',
                //$this->checkIsUniq($attribute, $this->national_code, $fail),
                new NationalCode()],
            'gender' => 'required|in:male,female',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'en_first_name' => 'nullable|max:255',
            'en_last_name' => 'nullable|max:255',
            'country_code' => 'nullable|exists:countries,phone',
            'mobile' => 'nullable|numeric',
            'email' => 'nullable|email|unique:users,email',
        ];
    }

    private function checkIsUniq($attribute, $value, $fail)
    {
        $user = User::where('national_code', $value)->first();
        if ($user && $user->is_national_code_active == 1) {
            $fail($attribute . ' is already in use.');
        }

    }
}
