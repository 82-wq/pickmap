<?php

namespace Database\Factories;

use App\Constants\TicketConstant;
use App\Models\Country;
use App\Models\State;
use App\Models\Ticket;
use App\Models\TicketAssign;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketAssignFactory extends Factory
{

    protected $model = TicketAssign::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'from_user_id' => User::factory(),
            'to_user_id' => User::factory(),
            'ticket_id' => Ticket::factory(),
            'is_archive' => rand(0,1),
            'is_notif_avalible' => rand(0,1),
            'is_pin' => rand(0,1),
        ];
    }
}
