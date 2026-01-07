<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\ApplyConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\Apply;
use App\Models\City;
use App\Models\ContractPackage;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ApplyFactory extends Factory
{
    protected $model = Apply::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'visa_id' => Visa::factory(),
            'country_id' => Country::factory(),
            'state_id' => State::factory(),
            'city_id' => City::factory(),
            'label_id' => null,
            'contract_package_id' => ContractPackage::factory(),
            'lawyer_id' => User::factory(),
            'execution_id' => User::factory(),
            'accountant_id' => User::factory(),
            'audit_agent_id' => User::factory(),
            'operator_id' => User::factory(),
            'file_number' => $this->faker->numberBetween(111111,999999),
            'status' => 'in_progress',
            'description' => $this->faker->text(),
        ];
    }
}
