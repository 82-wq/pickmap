<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class AddressFactory extends Factory
{
    protected $model = Address::class;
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
            'from_date' => $this->faker->date('Y-m-d'),
            'to_date' => $this->faker->date('Y-m-d'),
            'address' => $this->faker->address(),
            'zip_code' => $this->faker->numberBetween(1111,9999),
            'status' => new Sequence(implode(',',AddressConstant::Status)),
            'is_until_now' => rand(0,1),
        ];
    }
}
