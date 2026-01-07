<?php

namespace App\Http\Requests\Api\Panel\V3\TicketAssign;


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
        return [
            'ticket_id'    => 'required|numeric|exists:tickets,id',
            'to_user_id'   => 'required|numeric|exists:users,id',
        ];

    }
}
