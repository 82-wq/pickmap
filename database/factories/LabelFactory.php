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
use App\Models\Label;
use App\Models\State;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class LabelFactory extends Factory
{
    protected $model = Label::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'visa_id' => Visa::factory(),
            'name' => $this->faker->name(),
            'en_name' => $this->faker->name(),
        ];
    }
}
