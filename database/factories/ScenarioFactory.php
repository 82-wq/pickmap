<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Scenario;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ScenarioFactory extends Factory
{
    protected $model = Scenario::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'age' => rand(0,1),
            'single' => rand(0,1),
            'education' => rand(0,1),
            'language_certificate' => rand(0,1),
            'work_experience' => rand(0,1),
            'naati' => rand(0,1),
            'partner' => rand(0,1),
            'is_partner_has_assessment' => rand(0,1),
            'final_work_experience_code' => $this->faker->title(),
            'appraiser_organization' => $this->faker->title(),
            'course_title' => $this->faker->title(),
            'description' => $this->faker->text(),
            'reference_number' => $this->faker->numberBetween(1111,9999999),
        ];
    }
}
