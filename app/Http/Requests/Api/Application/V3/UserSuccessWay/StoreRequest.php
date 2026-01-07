<?php

namespace App\Http\Requests\Api\Application\V3\UserSuccessWay;


use App\Constants\TicketConstant;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{

    protected function prepareForValidation()
    {
        $this->merge(['user_id' => auth()->id()]);
    }

    public function rules()
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'apply_id' => 'nullable|numeric|exists:applies,id',
            'success_ways_id' => 'nullable|numeric|exists:success_ways,id',
            'self_target_id' => 'nullable|numeric|exists:success_way_categories,id',
            'reward_id' => 'nullable|numeric|exists:success_way_categories,id',
        ];
    }
}
