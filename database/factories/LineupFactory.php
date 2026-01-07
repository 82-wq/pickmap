<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Country;
use App\Models\Lineup;
use App\Models\State;
use Illuminate\Database\Eloquent\Factories\Factory;

class LineupFactory extends Factory
{

    protected $model = Lineup::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->firstName(),
            'en_name' => $this->faker->firstName(),
            'is_send_alert' => rand(0,1),
            'text' => $this->faker->text(191),
            'title' =>$this->faker->text(191),
        ];
    }
}
