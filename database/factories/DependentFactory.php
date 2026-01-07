<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\DependentConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Dependent;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class DependentFactory extends Factory
{
    protected $model = Dependent::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $is_alive = rand(0,1);
        return [
            'user_id' => User::factory(),
            'relative' => DependentConstant::relatives[rand(0,count(DependentConstant::relatives)-1)],
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'passport_number' => time().rand(11111,99999),
            'is_alive' => $is_alive,
            'date_of_birth' => $this->faker->date('Y-m-d'),
            'date_of_death' => $is_alive == 1 ? $this->faker->date('Y-m-d') : NULL,
            'country_of_birth' => Country::factory(),
            'state_of_birth' => State::factory(),
            'city_of_birth' => City::factory(),
            'country_of_residence' => Country::factory(),
            'state_of_residence' => State::factory(),
            'city_of_residence' => City::factory(),
            'residence_address' => $this->faker->address(),
            'phone_number' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
        ];
    }
}
