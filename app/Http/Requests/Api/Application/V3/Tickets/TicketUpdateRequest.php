<?php

namespace App\Http\Requests\Api\Application\V3\Tickets;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class TicketUpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        if (!$this->has('user_id')) {
            $this->merge(['user_id' => auth()->id()]);
        }
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'type' => 'required|in:status',
            'status' => 'required|in:'.TicketConstant::Status_Closed,
        ];

    }
}
