<?php

namespace App\Http\Requests\Api\Application\V3\Introduction;


use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class DeleteRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $id = $this->route('introduction');
        $this->merge(['id' => $id]);
    }


    public function rules()
    {
        $user_id = auth()->id();
        $rules['id'] = [
            'required',
            Rule::exists('notes', 'id')->where(function ($query) use ($user_id) {
                return $query->where(['user_id' => $user_id]);
            })
        ];
        return $rules;
    }
}