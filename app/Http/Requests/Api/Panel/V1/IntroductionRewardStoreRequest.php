<?php

namespace App\Http\Requests\Api\Panel\V1;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class IntroductionRewardStoreRequest extends FormRequest
{


    public function rules()
    {
        return [
            'wallet'      => 'numeric',
            'wallet_unit' => 'sometimes|in:AUd,IRR',
            'credit'      => 'numeric'
        ];
    }
}
