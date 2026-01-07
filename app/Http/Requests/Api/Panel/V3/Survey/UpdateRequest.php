<?php

namespace App\Http\Requests\Api\Panel\V3\Survey;


use App\Constants\AddressConstant;
use App\Constants\AssessmentMadeConstant;
use App\Http\Requests\BaseRequest;

class UpdateRequest extends BaseRequest
{
    public function rules():array
    {
        return [
            'id' => 'required_if:id, >, 0|numeric|exists:survey,id',
            'title' => 'required|string|max:191',
            'visa_id' => 'required|numeric|exists:visas,id',
            'label_id' => 'required_if:is_for_visa,==,0|numeric|exists:labels,id',
            'is_for_visa' => 'nullable|int|max:1',
            'is_active' => 'nullable|int|max:1',
        ];
    }
}
