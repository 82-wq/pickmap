<?php

namespace App\Http\Requests\Api\Application\V3\Certificate;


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
        // merge user_id auth
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules()
    {
		$id        = $this->get('id');
    	$user_id = Auth::id();
		$rules['id']     = [
			"required",
			Rule::exists('certificates')->where(function ($query) use($id,$user_id) {
				return $query->where('id', $id)->where('user_id', $user_id);
			}),
		];

		return $rules;
    }
}
