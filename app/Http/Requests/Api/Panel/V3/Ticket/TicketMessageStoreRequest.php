<?php

namespace App\Http\Requests\Api\Panel\V3\Ticket;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class TicketMessageStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {

    }

    public function rules()
    {
        return [
            'user_id'      => 'required|numeric|exists:users,id',
            'ticket_id'    => 'required|numeric|exists:tickets,id',
            'role'         => 'required|in:'.TicketConstant::TicketMessageRole_Support,
            'content'      => 'nullable|string',
            'file'         => 'nullable',
        ];

    }
}
