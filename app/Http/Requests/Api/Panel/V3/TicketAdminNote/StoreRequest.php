<?php

namespace App\Http\Requests\Api\Panel\V3\TicketAdminNote;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {

    }

    public function rules()
    {
        $validatedData = [
            'user_id'      => 'required|numeric|exists:users,id',
            'ticket_id'    => 'required|numeric|exists:tickets,id',
            'content'      => 'nullable|string|max:1000',
        ];

        return $validatedData;
    }
}
