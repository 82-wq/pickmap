<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\State;
use App\Models\TicketTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketTemplateFactory extends Factory
{

    protected $model = TicketTemplate::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->name(),
            'content' => $this->faker->text(),
        ];
    }
}
