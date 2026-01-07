<?php

namespace App\Http\Requests\Api\Application\V3\Tickets;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class TicketStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
        $this->merge(['priority' => TicketConstant::Priority_Medium]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'apply_id' => 'nullable|numeric|exists:applies,id',
            'subject' => 'required|string',
            'department' => 'required|in:' . implode(',',TicketConstant::Departments),
//            'priority' => 'required|in:' . implode(',',TicketConstant::Priorities),
            'content' => 'required|string|max:1000',
        ];

    }
}
