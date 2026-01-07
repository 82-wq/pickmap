<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\VerificationCode;
use App\Models\State;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class SMSVerificationCodeFactory extends Factory
{

    protected $model = VerificationCode::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'code' => $this->faker->numberBetween(111111,999999),
            'expired_at' => Carbon::now()->addMinute(2),
        ];
    }
}
