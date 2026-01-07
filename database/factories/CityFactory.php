<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class CityFactory extends Factory
{
    protected $model = City::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->city();
        return [
            'state_id' => State::factory(),
            'country_id' => Country::factory(),
            'welsh_name' => strtoupper($name),
            'name' => $name,
        ];
    }
}
