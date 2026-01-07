<?php

namespace Database\Factories;

use App\Constants\AddressConstant;
use App\Constants\DependentConstant;
use App\Constants\UserConstant;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Dependent;
use App\Models\DependentCertificateChange;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class DependentCertificateChangeFactory extends Factory
{
    protected $model = DependentCertificateChange::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'dependent_id' => Dependent::factory(),
            'type' => DependentConstant::types[rand(0,count(DependentConstant::types)-1)],
            'old' => $this->faker->firstName(),
            'new' => $this->faker->lastName(),
            'description' => $this->faker->text(),
        ];
    }
}
