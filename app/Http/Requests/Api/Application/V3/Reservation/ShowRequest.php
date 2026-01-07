<?php

namespace App\Http\Requests\Api\Application\V3\Reservation;


use App\Http\Requests\BaseRequest;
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
        $id = $this->route('reservation');
        $this->merge(['id' => $id]);
    }


    public function rules()
    {
        $user_id = auth()->id();
        $rules['id'] = [
            'required',
            Rule::exists('reservations', 'id')->where(function ($query) use ($user_id) {
                return $query->where(['user_id' => $user_id]);
            })
        ];
        return $rules;
    }
}