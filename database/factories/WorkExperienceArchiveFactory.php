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
use App\Models\WorkExperienceArchive;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class WorkExperienceArchiveFactory extends Factory
{
    protected $model = WorkExperienceArchive::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'work_experiences_id' => WorkExperience::factory(),
            'country_id' => Country::factory(),
            'state_id' => State::factory(),
            'city_id' => City::factory(),
            'archive_name' => $this->faker->title(),
            'title' => $this->faker->title(),

        ];
    }
}
