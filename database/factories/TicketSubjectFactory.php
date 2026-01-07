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
use App\Models\TicketSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class TicketSubjectFactory extends Factory
{
    protected $model = TicketSubject::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'group' => $this->faker->name(),
        ];
    }
}
