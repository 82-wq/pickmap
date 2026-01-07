<?php

namespace App\Http\Requests\Panel;

use App\Models\Invitation;
use Illuminate\Foundation\Http\FormRequest;

class InvitationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id'       => 'required|exists:users,id',
            'state_id'      => 'required|exists:states,id',
            'visa'          => 'required|in:'.implode(',',Invitation::VISA_LIST),
            'pure_score'    => 'required|integer|min:0',
            'date_received' => 'required|date',
            'description'   => 'nullable|string'
        ];
    }
}
