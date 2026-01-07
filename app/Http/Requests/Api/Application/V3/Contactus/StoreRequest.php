<?php

namespace App\Http\Requests\Api\Application\V3\Contactus;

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
	public function rules()
	{
        $user_id = auth()->id();
        $apply_id = $this->get('apply_id');
        $rules['apply_id'] = [
            'required',
            Rule::exists('applies','id')->where(function ($query) use ($user_id, $apply_id) {
                return $query->where(['id' => $apply_id,'user_id' => $user_id]);
            })
        ];
        $rules['contact_with'] = "required|in:lawyer,consultant,finance";
        $rules['context'] = "required|string|max:500";
        $rules['visa_id'] = "required|exists:visas,id";
        return $rules;
	}
}