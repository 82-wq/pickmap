<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\Category;
use App\Models\Country;
use App\Models\DiscountCode;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class DiscountCodeFactory extends Factory
{
    protected $model = DiscountCode::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $price = [100,150,250,500,1000];
        return [
            'code' => Str::random(15),
            'price' => $price[rand(0,count($price)-1)] * 38000,
            'is_used' => rand(0,1),
        ];
    }
}
