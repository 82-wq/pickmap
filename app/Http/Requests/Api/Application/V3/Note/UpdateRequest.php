<?php

namespace App\Http\Requests\Api\Application\V3\Note;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $id = $this->route('note');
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
//        $rules['text'] = "required|string|max:2000";
        return $rules;
    }
}
