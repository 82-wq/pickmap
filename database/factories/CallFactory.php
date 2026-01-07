<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\Apply;
use App\Models\Call;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class CallFactory extends Factory
{
    protected $model = Call::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'apply_id' => Apply::factory(),
            'user_id' => User::factory(),
            'visa_id' => Visa::factory(),
            'expert_id' => User::factory(),
            'date' => Carbon::now(),
            'contact_with' => $this->faker->text(),
            'message' => $this->faker->text(),
            'is_call' => rand(0,1),

        ];
    }
}
