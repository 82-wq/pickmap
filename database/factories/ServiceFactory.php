<?php

namespace Database\Factories;

use App\Constants\BankConstant;
use App\Constants\UserConstant;
use App\Models\BankAccount;
use App\Models\Country;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    protected $model = Service::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'name' => $this->faker->name(),
            'price' => rand(1111,9999),
            'unit' => new Sequence('Minutes', 'Hour', 'Session', 'Service'),
            'amount' => rand(1111,9999),
            'discount_percent' => rand(1111,9999),
            'type' => new Sequence('5X', 'FileNote'),
            'link' => $this->faker->url(),
            'description' => $this->faker->text(),
        ];
    }
}
