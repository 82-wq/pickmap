<?php

namespace App\Http\Requests\Api\Application\V3\FamilyJoinRequest;


use App\Constants\FamilyConstant;
use App\Constants\UserConstant;
use App\Http\Requests\BaseRequest;
use App\Rules\NationalCode;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends BaseRequest
{


    protected function prepareForValidation()
    {
        $this->request->add([
            'status' => 'pending',
            'user_id' => Auth::id()
        ]);
    }

    public function rules()
    {
        return [
            'relation_type' => ['required', FamilyConstant::FAMILY_RELATION_TYPES_FOR_VALIDATION],
            'national_code' => ['required', new NationalCode()],
            'first_name'    => 'nullable|max:191',
            'last_name'     => 'nullable|max:191',
            'gender'        => ['nullable', UserConstant::GENDER_FOR_VALIDATION]
        ];
    }
}