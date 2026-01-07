<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplySurvey;
use App\Models\ApplySurveyResult;
use App\Models\Country;
use App\Models\Label;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionItems;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplySurveyResultFactory extends Factory
{
    protected $model = ApplySurveyResult::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'apply_survey_id' => ApplySurvey::factory(),
            'survey_question_id' => SurveyQuestion::factory(),
            'survey_question_item_id' => SurveyQuestionItems::factory(),
            'question_value' => $this->faker->firstName,
        ];
    }
}
