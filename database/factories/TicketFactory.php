<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\TicketConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\Apply;
use App\Models\City;
use App\Models\Country;
use App\Models\Label;
use App\Models\State;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;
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
            'subject' => $this->faker->name(),
            'department' => TicketConstant::Departments[rand(0,1)],
            'priority' => TicketConstant::Priority_Low,
            'ticket_number' => generateTicketNumber(),
            'status' => new Sequence(implode(',',TicketConstant::Status)),
            'client_can_send_file' => rand(0,1),
            'apply_time_label_id_start_ticket' => Label::factory(),
            'apply_time_label_id_end_ticket' => Label::factory(),
            'apply_time_operator_id_start_ticket' => User::factory(),
            'apply_time_operator_id_end_ticket' => User::factory(),
        ];
    }
}
