<?php

namespace Database\Factories;

use App\Constants\BankConstant;
use App\Constants\UserConstant;
use App\Models\BankAccount;
use App\Models\Country;
use App\Models\User;
use App\Models\UserAlert;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class UserAlertFactory extends Factory
{
    protected $model = UserAlert::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'en_name' => $this->faker->firstName,
            'fa_name' => $this->faker->firstName,
            'en_slug' => $this->faker->slug,
            'is_active' => rand(0,1),
        ];
    }
}
