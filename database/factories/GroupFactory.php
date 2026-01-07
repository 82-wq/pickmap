<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\Country;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class GroupFactory extends Factory
{
    protected $model = Group::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'image' => $this->faker->imageUrl(),
            'name' => $this->faker->lastName(),
            'en_name' => $this->faker->firstName(),
            'abbreviation' => NULL,
        ];
    }
}
