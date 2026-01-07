<?php

namespace Database\Factories;

use App\Models\ApplyAssessment;
use App\Models\ApplyAssessmentWorkExperienceScore;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

class ApplyAssessmentWorkExperienceScoreFactory extends Factory
{

    protected $model = ApplyAssessmentWorkExperienceScore::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'apply_assessment_id' => ApplyAssessment::factory(),
            'job_line' => $this->faker->name(),
            'start_work_experience_date' => Carbon::now(),
            'end_work_experience_date' => Carbon::now()->addMonth(),
            'country' => new Sequence('Australia', 'Overseas'),
        ];
    }
}
