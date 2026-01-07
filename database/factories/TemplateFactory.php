<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\Template;
use Illuminate\Database\Eloquent\Factories\Factory;

class TemplateFactory extends Factory
{

    protected $model = Template::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'category_id' => Category::factory(),
            'title' => $this->faker->title(),
            'template_file' => $this->faker->url(),
            'tags' => NULL,
        ];
    }
}
