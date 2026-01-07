<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\Category;
use App\Models\Country;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $model = new Sequence('installments','documents_visa','lineups','documents_work_experience','documents_education','documents_language_certificate','documents_military','documents_user_visa_history');
        return [
            'model_name' => $model,
            'symbol' => $this->faker->name(),
            'name' => $this->faker->name(),
            'en_name' => $this->faker->lastName(),
            'other' => ($model == 'installments' ? '{type:"installment"}' : NULL),
        ];
    }
}
