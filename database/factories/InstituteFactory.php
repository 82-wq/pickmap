<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Institute;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class InstituteFactory extends Factory
{
    protected $model = Institute::class;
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
            'create_user_id' => User::factory(),
            'contact_person_firstname' => $this->faker->firstName(),
            'contact_person_lastname' => $this->faker->lastName(),
            'contact_person_email' => $this->faker->email(),
            'contact_person_phone' => $this->faker->phoneNumber(),
            'name' => $this->faker->name(),
            'code' => $this->faker->text(10),
        ];
    }
}
