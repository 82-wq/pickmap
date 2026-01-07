<?php

namespace Database\Factories;

use App\Constants\LanguageCertificateConstant;
use App\Models\Country;
use App\Models\Gap;
use App\Models\LanguageCertificate;
use App\Models\VerificationCode;
use App\Models\State;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

class GapFactory extends Factory
{

    protected $model = Gap::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->name(),
            'from_date' => Carbon::now(),
            'to_date' =>Carbon::now(),
            'description' => $this->faker->text(),
            'status' => \App\Constants\GapConstant::Status[rand(0,2)],
            'reject_note' => $this->faker->text(),
        ];
    }
}
