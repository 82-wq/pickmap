<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\UserNotifications;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class UserNotificationsFactory extends Factory
{
    protected $model = UserNotifications::class;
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
            'link' => $this->faker->url(),
            'is_read' => rand(0,1),
        ];
    }
}
