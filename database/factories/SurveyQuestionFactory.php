<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\State;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

class SurveyQuestionFactory extends Factory
{

    protected $model = SurveyQuestion::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'survey_id' => Survey::factory(),
            'type' => new Sequence('input', 'radio'),
            'title' => $this->faker->title(),
            'is_required' => rand(0,1),
            'position' => rand(1,9),
        ];
    }
}
