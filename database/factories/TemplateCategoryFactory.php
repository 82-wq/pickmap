<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Factories\Factory;

class TemplateCategoryFactory extends Factory
{

    protected $model = TemplateCategory::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'visa_id' => Visa::factory(),
            'title' => $this->faker->title(),
        ];
    }
}
