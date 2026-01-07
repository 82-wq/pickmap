<?php

namespace App\Http\Requests\Api\Application\V3\Bell;


use App\Http\Requests\BaseRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class ShowRequest extends BaseRequest
{

    protected function prepareForValidation()
    {
        $id = $this->route('bell');
        $this->merge(['id' => $id]);
    }


    public function rules()
    {
        $user_id = Auth::id();
        $rules['id']     = [
            "required",
            Rule::exists('bells')->where(function ($query) use($user_id) {
                return $query->where('user_id', $user_id);
            }),
        ];

        return $rules;
    }
}