<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\AppraiserOrganization;
use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class AppraiserOrganizationFactory extends Factory
{
    protected $model = AppraiserOrganization::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'code' => $this->faker->text(5),
            'name' => $this->faker->name(),
            'website' => $this->faker->imageUrl(),
        ];
    }
}
