<?php

namespace Database\Factories;

use App\Constants\TicketConstant;
use App\Models\Country;
use App\Models\State;
use App\Models\Ticket;
use App\Models\TicketAdminNote;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketAdminNoteFactory extends Factory
{

    protected $model = TicketAdminNote::class;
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
            'content' => $this->faker->text(),
        ];
    }
}
