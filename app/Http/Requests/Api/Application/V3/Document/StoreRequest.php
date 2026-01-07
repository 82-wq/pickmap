<?php

namespace App\Http\Requests\Api\Application\V3\Document;

use App\Http\Requests\BaseRequest;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class StoreRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        //        $this->merge(['date_written'=>Carbon::now()]);
    }


    public function rules()
    {
        return [
            'apply_id' => 'required|exists:applies,id',
            'visa_id'  => 'exists:visas,id',
            'text'     => 'required|string|max:2000',
        ];
    }
}