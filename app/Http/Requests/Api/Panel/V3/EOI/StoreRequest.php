<?php

namespace App\Http\Requests\Api\Panel\V3\EOI;


use App\Constants\EOIConstant;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['operator_id'=>auth()->id()]);
    }

    public function rules()
    {

        return [
            'user_id' => 'required|integer|exists:users,id',
            'apply_id' => 'required|integer|exists:applies,id',
            'visa_id' => 'required|integer|exists:visas,id',
            'operator_id' => 'required|integer|exists:users,id',
//            'state_id' => 'required|integer|exists:states,id',
//            'subclass' => 'required|string|in:'.implode(',', EOIConstant::SubclassKey),
            'job_code_id' => 'required|integer|exists:job_codes,id',
//            'created_at' => 'required|data',
        ];

    }
}
