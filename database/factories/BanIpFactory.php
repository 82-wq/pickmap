<?php

namespace Database\Factories;

use App\Constants\UserConstant;
use App\Models\BanIp;
use App\Models\Country;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class BanIpFactory extends Factory
{
    protected $model = BanIp::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'ip' => $this->faker->ipv4(),
            'expired_at' => Carbon::now()->addMinute(1),
        ];
    }
}
