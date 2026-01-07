<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionItems;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class SurveyQuestionItemsFactory extends Factory
{
    protected $model = SurveyQuestionItems::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'survey_question_id' => SurveyQuestion::factory(),
            'item_label' => $this->faker->firstName(),
            'item_value' => rand(1,5),
        ];
    }
}
