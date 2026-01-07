<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\UserVisaHistory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class UserVisaHistoryFactory extends Factory
{
    protected $model = UserVisaHistory::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'country_id' => Country::factory(),
            'state_id' => State::factory(),
            'city_id' => City::factory(),
            'visa_type' => $this->faker->name,
            'get_at' => Carbon::now(),
            'expired_at' => Carbon::now(),
            'enter_country_at' => Carbon::now(),
            'exit_country_at' => Carbon::now(),
            'rejected_at' => Carbon::now(),
            'families' => $this->faker->text(),
            'reject_reason' => $this->faker->text(),
            'has_assessment' => rand(0,1),
            'is_rejected' => rand(0,1),
        ];
    }
}
