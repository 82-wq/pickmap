<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Constants\UserChangeConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserChangeUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id'      => $this->route('user_change')
        ]);
    }

    public function rules()
    {


        return [
            'user_id'     => 'required|numeric|exists:users,id',
            'id'          => ['required', Rule::exists('user_changes', 'id')->where('user_id', $this->get('user_id'))],
            'type'        => ['required', UserChangeConstant::TYPES_FOR_VALIDATION],
            'old'         => 'nullable|max:127',
            'new'         => 'nullable|max:127',
            'description' => 'nullable|max:1024',
            'change_at'   => 'nullable|date'
        ];


        /////////////// Dont remove below validation
        ///
//        return [
//            'user_id'     => 'required|numeric|exists:users,id',
//            'id'          => ['required', Rule::exists('user_changes', 'id')->where('user_id', $this->get('user_id'))],
//            'type'        => ['required', UserChangeConstant::TYPES_FOR_VALIDATION],
//            'old'         => 'required|max:127',
//            'new'         => 'required|max:127',
//            'description' => 'required|max:1024',
//            'change_at'   => 'required|date'
//        ];
    }
}
