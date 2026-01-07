<?php

namespace App\Http\Requests\Api\Application\V3\UserSuccessWay;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'self_target_id' => 'nullable|numeric|exists:success_way_categories,id',
            'reward_id' => 'nullable|numeric|exists:success_way_categories,id',
        ];
    }
}
