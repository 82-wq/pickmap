<?php

namespace App\Http\Requests\Api\Panel\V1\TripHistory;

use Illuminate\Foundation\Http\FormRequest;

class UserTripHistoryIndexRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->route('user'),
        ]);
    }

    public function rules()
    {
        return [
            'user_id'      => 'required|numeric|exists:users,id',
        ];
    }
}
