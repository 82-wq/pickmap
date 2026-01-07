<?php

namespace App\Http\Requests\Api\Application\V3\Reservation;


use App\Http\Requests\BaseRequest;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class StoreRequest extends BaseRequest
{

    public function rules()
    {
        return [
			'session_id' => 'required|exists:reservation_session,id',
        ];
    }
}