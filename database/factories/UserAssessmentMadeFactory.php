<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\Country;
use App\Models\User;
use App\Models\UserAssessment;
use App\Models\UserAssessmentMade;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class UserAssessmentMadeFactory extends Factory
{
    protected $model = UserAssessmentMade::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'assessment_result' => new Sequence('Negative', 'Positive'),
            'final_course_code' => $this->faker->text(10),
            'date_received' => Carbon::now(),
            'description' =>  $this->faker->text(10),
            'reference_number' =>  $this->faker->text(10),
        ];
    }
}
