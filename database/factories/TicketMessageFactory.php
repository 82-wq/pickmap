<?php

namespace Database\Factories;

use App\Constants\TicketConstant;
use App\Models\Country;
use App\Models\State;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketMessageFactory extends Factory
{

    protected $model = TicketMessage::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'ticket_id' => Ticket::factory(),
            'user_id' => User::factory(),
            'role' => TicketConstant::TicketMessageRole[rand(0,1)],
            'content' => $this->faker->text(),
            'is_read' => rand(0,1)
        ];
    }
}
