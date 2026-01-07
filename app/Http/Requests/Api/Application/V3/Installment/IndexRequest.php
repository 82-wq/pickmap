<?php

namespace App\Http\Requests\Api\Application\V3\Installment;


use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class IndexRequest extends BaseRequest
{

    public function rules()
    {
        $user_id = auth()->id();

        $rules = [
            'data_type' => 'nullable|in:installment,borrow,assessment,thirdparty',
        ];

        $rules['apply_id'] = [
            'required',
            Rule::exists('applies', 'id')->where(function ($query) use ($user_id) {
                return $query->where(['user_id' => $user_id]);
            })
        ];
        return $rules;
    }
}