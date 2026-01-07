<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\User;
use App\Models\UserChange;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class UserChangeFactory extends Factory
{
    protected $model = UserChange::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'type' => new Sequence('first_name', 'last_name', 'birth_date'),
            'old' => $this->faker->firstName(),
            'new' => $this->faker->firstName(),
            'description' => $this->faker->text(),
            'change_at' => Carbon::now(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
