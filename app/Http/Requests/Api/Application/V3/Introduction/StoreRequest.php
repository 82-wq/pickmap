<?php

namespace App\Http\Requests\Api\Application\V3\Introduction;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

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
          'full_name' => 'required|string|max:50',
          'mobile' => 'required|string|max:20',
          'description' => 'required|string|max:500',
          'referred_visa_name' => 'required|string|max:100',
        ];
        $user_id = auth()->id();
//        $rules['apply_id'] = [
//            'required',
//            Rule::exists('applies', 'id')->where(function ($query) use ($user_id) {
//                return $query->where(['user_id' => $user_id]);
//            })
//        ];
        $rules['apply_id'] = 'nullable';
        $rules['full_name'] = 'required|string|max:20';
        $rules['mobile'] = 'required|string|max:20';
        $rules['description'] = 'required|string|max:500';
        $rules['referred_visa_name'] = 'required|max:127';
        return $rules;
    }
}
