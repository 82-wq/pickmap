<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Education;
use App\Models\State;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class EducationFactory extends Factory
{
    protected $model = Education::class;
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
            'name' => $this->faker->name(),
            'university_section' => rand(0,1),
            'from_date' => Carbon::now(),
            'to_date' => Carbon::now(),
            'is_until_now' => rand(0,1),
            'address' => $this->faker->address(),
            'average' => $this->faker->randomFloat(),
            'field' => $this->faker->name(),
            'campus_name' => $this->faker->name(),
            'degree_type' => new Sequence('full_time', 'part_time'),
            'status' => new Sequence('pending', 'accepted', 'rejected'),
            'reject_note' => $this->faker->text(),
        ];
    }
}
