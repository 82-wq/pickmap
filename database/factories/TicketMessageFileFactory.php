<?php

namespace Database\Factories;

use App\Constants\TicketConstant;
use App\Models\Country;
use App\Models\State;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketMessageFile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketMessageFileFactory extends Factory
{

    protected $model = TicketMessageFile::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'ticket_message_id' => TicketMessage::factory(),
            'url' => $this->faker->url(),
            'size' => rand(1111,9999),
            'type' => TicketConstant::TicketMessageFileTypes[rand(0,4)]
        ];
    }
}
