<?php

namespace Database\Factories;

use App\Models\Error;
use Illuminate\Database\Eloquent\Factories\Factory;

class ErrorFactory extends Factory
{
    protected $model = Error::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->name();
        return [
            'name' => $name,
            'en_name' => $name,
        ];
    }
}
