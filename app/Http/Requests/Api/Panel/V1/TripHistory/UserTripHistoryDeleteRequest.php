<?php

namespace App\Http\Requests\Api\Panel\V1\TripHistory;

use App\Constants\UserVisaHistoryConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserTripHistoryDeleteRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->request->add([
            'user_id' => $this->route('user'),
            'id'      => $this->route('trip_history')
        ]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
        ];
    }
}
