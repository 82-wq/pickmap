<?php

namespace App\Http\Requests\Api\Application\V3\Event;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class EventStoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
//        if (!$this->has('user_id')) {
//        }
        $this->merge(['user_id' => auth()->id()]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|not_in:0|exists:users,id',
            'event_id' => 'nullable|numeric|exists:events,id',
        ];

    }
}
