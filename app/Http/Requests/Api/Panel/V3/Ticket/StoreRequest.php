<?php

namespace App\Http\Requests\Api\Panel\V3\Ticket;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'apply_id' => 'required|numeric|exists:applies,id',
            'subject' => 'required|string|max:191',
            'department' => 'required|in:' . implode(',',TicketConstant::Departments),
            'priority' => 'required|in:' . implode(',',TicketConstant::Priorities),
            'content' => 'nullable|string|max:10000',
        ];

    }
}
