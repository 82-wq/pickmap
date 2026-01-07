<?php

namespace App\Http\Requests\Api\Panel\V3\EOI;

use App\Constants\EOIConstant;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation() {}

    public function rules()
    {

        return [
            'status' => 'required|in:'.implode(',',EOIConstant::EOI_STATUS),
            'invitation_status' => 'nullable|in:'.implode(',',EOIConstant::FinalInvitationResultKey),
            'created_at' => 'required|date',
        ];

    }
}
