<?php

namespace App\Http\Requests\Api\Application\V3\Introduction;

use App\Http\Requests\BaseRequest;
use App\Models\Introduction;
use Illuminate\Validation\Rule;

/**
 * App\Http\Requests\Api\Customer\LoginRequest
 *
 * @property string $mobile
 * @mixin \Request
 */
class UpdateRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $id = $this->route('introduction');
        $this->merge(['introduction' => $id]);
    }


    public function rules()
    {
        return [
            'introduction'           => [
                'required',
                Rule::exists('introductions', 'id')->where('user_id', auth()->id())
            ],
            'introduction_reward_id' => [
                'required',
                Rule::exists('introduction_rewards', 'id')->whereNull('deleted_at'),
                $this->thisIntroductionsIsForThisVisa()
            ]
        ];
    }

    public function thisIntroductionsIsForThisVisa()
    {
        $introduction = Introduction::query()->findOrFail($this->introduction);
        return Rule::exists('rewardable_visas')->where(function ($q)use($introduction) {
            return $q->where('rewarded_visas_id',$introduction->rewarded_visas_id)->where('introduction_reward_id',$this->introduction_reward_id);
        });
    }
}
