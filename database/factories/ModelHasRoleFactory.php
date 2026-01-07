<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\City;
use App\Models\Country;
use App\Models\ModelHasRole;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ModelHasRoleFactory extends Factory
{
    protected $model = ModelHasRole::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->city();
        return [
            'role_id' => 1,
            'model_type' => User::factory(),
            'model_id' => User::factory(),
        ];
    }
}
