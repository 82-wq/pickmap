<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\TripHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class TripHistoryFactory extends Factory
{
    protected $model = TripHistory::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'country_id' => Country::factory(),
            'state_id' => State::factory(),
            'city_id' => City::factory(),
            'user_id' => User::factory(),
            'is_visa_needed' => rand(0,1),
            'enter_country_at' => $this->faker->date('Y-m-d'),
            'exit_country_at' => $this->faker->date('Y-m-d'),
            'families' => $this->faker->text,
            'travel_reason' => $this->faker->text,
        ];
    }
}
