<?php

namespace App\Http\Requests\Api\Application\V3\UserChange;

use App\Constants\UserChangeConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if (!$this->has('user_id')){
            $this->merge(['user_id'=> auth()->id()]);
        }
    }

    public function rules()
    {
         $rules = [
            'user_id'     => 'required|numeric|exists:users,id',
            'type'        => ['required', UserChangeConstant::TYPES_FOR_VALIDATION],
            'old'         => 'required|max:127',
            'new'         => 'required|max:127',
            'description' => 'required|max:1024',
            'change_at'   => 'required|date'
        ];

        if($this->request->get('type') === UserChangeConstant::BIRTH_DATE) {
            $rules['old'] = 'required|date';
            $rules['new'] = 'required|date';
        }

        return $rules;
    }

}
