<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\Country;
use App\Models\User;
use App\Models\UserAssessment;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class UserAssessmentFactory extends Factory
{
    protected $model = UserAssessment::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'course_code' => $this->faker->text(10),
            'assessment_organization' => $this->faker->text(10),
            'assessment_date' => Carbon::now(),
        ];
    }
}
