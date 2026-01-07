<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Label;
use App\Models\State;
use App\Models\Survey;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class SurveyFactory extends Factory
{
    protected $model = Survey::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $is_for_visa = rand(0,1);
        return [
            'visa_id' => Visa::factory(),
            'label_id' => $is_for_visa == 1 ? NULL : Label::factory(),
            'title' => $this->faker->firstName(),
            'is_for_visa' => $is_for_visa,
            'is_active' =>rand(0,1),
        ];
    }
}
