<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\ApplySurvey;
use App\Models\Country;
use App\Models\Label;
use App\Models\Survey;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplySurveyFactory extends Factory
{
    protected $model = ApplySurvey::class;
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
            'survey_id' => Survey::factory(),
            'label_id' => Label::factory(),
            'operator_id' => User::factory(),
        ];
    }
}
