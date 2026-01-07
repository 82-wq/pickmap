<?php

namespace Database\Factories;

use App\Constants\BankConstant;
use App\Constants\UserConstant;
use App\Models\BankAccount;
use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class BankAccountFactory extends Factory
{
    protected $model = BankAccount::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'name' => BankConstant::Bank_List[rand(0,19)],
            'account_owner' => $this->faker->name(),
            'account_number' => $this->faker->numberBetween(111111,999999),
            'sheba_number' => $this->faker->numberBetween(1111111111,9999999999),
            'cart_number' => $this->faker->numberBetween(1111111111,9999999999),
            'is_active' => 1,
            'sort' => 1,
        ];
    }
}
