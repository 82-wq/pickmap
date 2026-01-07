<?php

namespace App\Http\Requests\Api\Panel\V3\UserBirthCertificateChange;


use App\Constants\TicketConstant;
use App\Constants\UserChangeConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge(
            [
                'user_id' => $this->route('user'),
            ]
        );
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'type' => 'required|in:' . implode(',', UserChangeConstant::TYPES),
            'old' => 'required|string|max:100',
            'new' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'change_at' => 'required|date|max:10',
        ];

    }
}
