<?php

namespace Database\Factories;

use App\Constants\AdmissionConstant;
use App\Constants\CriticsAndSuggestionsConstant;
use App\Constants\UserConstant;
use App\Models\Admission;
use App\Models\Apply;
use App\Models\Country;
use App\Models\CriticsAndSuggestions;
use App\Models\User;
use App\Models\UserChange;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class CriticsAndSuggestionsFactory extends Factory
{
    protected $model = CriticsAndSuggestions::class;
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
            'operator_id' => User::factory(),
            'content' => $this->faker->text(),
            'type' => new Sequence(implode(',',CriticsAndSuggestionsConstant::TYPES)),
            'status' => 1,
        ];
    }
}
