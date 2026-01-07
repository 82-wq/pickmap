<?php

namespace Database\Factories;

use App\Constants\BankConstant;
use App\Constants\UserConstant;
use App\Models\BankAccount;
use App\Models\Country;
use App\Models\structureLabel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class StructureLabelFactory extends Factory
{
    protected $model = structureLabel::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'title' => $this->faker->firstName(),
            'en_title' => $this->faker->lastName(),
        ];
    }
}
