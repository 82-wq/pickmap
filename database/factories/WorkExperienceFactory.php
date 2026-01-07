<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Constants\WorkExperienceConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use App\Models\WorkExperience;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class WorkExperienceFactory extends Factory
{
    protected $model = WorkExperience::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'apply_id' => Apply::factory(),
            'visa_id' => Visa::factory(),
            'country_id' => Country::factory(),
            'state_id' => State::factory(),
            'city_id' => City::factory(),
            'title' => $this->faker->title(),
            'code' => $this->faker->numberBetween(11111,9999999999),
            'code_description' => $this->faker->title(),
            'status' => new Sequence('pending', 'accepted', 'rejected'),
        ];
    }
}
