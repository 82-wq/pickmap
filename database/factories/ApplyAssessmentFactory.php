<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\ApplyAssessmentConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplyAssessment;
use App\Models\AppraiserOrganization;
use App\Models\Country;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplyAssessmentFactory extends Factory
{
    protected $model = ApplyAssessment::class;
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
            'apply_assessment_operator_id' => User::factory(),
            'submit_assessment_operator_id' => User::factory(),
            'appraiser_organization_id' => AppraiserOrganization::factory(),
            'job_code_id' => NULL,
            'assessment_submit_date' => Carbon::now(),
            'reference_number' => $this->faker->text(50),
            'appraiser_organization_has_comment' => rand(0,1),
            'appraiser_organization_comment_date' => Carbon::now(),
            'assessment_result' => new Sequence(implode(',',ApplyAssessmentConstant::AssessmentResultKey)),
            'assessment_result_date' => Carbon::now(),
            'assessment_score' => new Sequence(implode(',',ApplyAssessmentConstant::AssessmentScoreKey)),
        ];
    }
}
