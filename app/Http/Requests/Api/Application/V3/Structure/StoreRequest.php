<?php

namespace App\Http\Requests\Api\Application\V3\Structure;

use App\Http\Requests\BaseRequest;
use App\Traits\TraitHandleStringFile;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class StoreRequest extends BaseRequest
{

    use TraitHandleStringFile;

    protected function prepareForValidation()
    {
        $this->handleStringFile('form',true);
    }



    public function rules()
    {
        $user_id = auth()->id();
        $apply_id = $this->get('apply_id');
        $group_id = $this->get('group_id');
        $rules['apply_id'] = [
            'required',
            Rule::exists('applies', 'id')->where(function ($query) use ($user_id) {
                return $query->where(['user_id' => $user_id]);
            })
        ];
        $rules['group_id'] = [
            'required',
            Rule::exists('apply_group','group_id')->where(function ($query) use ($apply_id) {
                return $query->where(['apply_id' => $apply_id,'status'=>'open']);
            })
        ];

        $rules['mission_id'] = [
            'required',
            Rule::exists('structures','id')->where(function ($query) use ($group_id) {
                return $query->where('parent_id','!=',0)->where(['group_id' => $group_id,'for'=>'client']);
            })
        ];
        return $rules;
    }
}